<?php
declare(strict_types=1);

final class AdminAvisosController extends Controller
{
    private const RULES = [
        'titulo'            => 'required|max:180',
        'categoria_id'      => 'required|int',
        'resumen'           => 'max:300',
        'contenido'         => 'required|max:20000',
        'fecha_publicacion' => 'required|date',
        'fecha_expiracion'  => 'date',
    ];
    private const LABELS = [
        'titulo' => 'El título', 'categoria_id' => 'La categoría', 'resumen' => 'El resumen',
        'contenido' => 'El contenido', 'fecha_publicacion' => 'La fecha de publicación', 'fecha_expiracion' => 'La fecha de expiración',
    ];

    public function index(): void
    {
        $this->view('admin/avisos/index', ['titulo' => 'Avisos', 'avisos' => Aviso::todos()], 'admin');
    }

    public function create(): void
    {
        $this->form(null);
    }

    public function edit(int $id): void
    {
        $this->form($this->findOrFail($id));
    }

    public function store(): void
    {
        $data = $this->collect();
        $this->check($data, '/admin/avisos/crear');
        Aviso::crear($this->clean($data), (int) Auth::user()['id']);
        $this->ok($data['publicado'] ? 'Aviso creado y publicado.' : 'Aviso guardado como borrador.');
        $this->redirect('/admin/avisos');
    }

    public function update(int $id): void
    {
        $this->findOrFail($id);
        $data = $this->collect();
        $this->check($data, "/admin/avisos/$id/editar");
        Aviso::actualizar($id, $this->clean($data));
        $this->ok('Aviso actualizado.');
        $this->redirect('/admin/avisos');
    }

    public function toggle(int $id): void
    {
        $a = $this->findOrFail($id);
        Aviso::alternar($id);
        $this->ok($a['publicado'] ? 'Aviso despublicado.' : 'Aviso publicado.');
        $this->redirect('/admin/avisos');
    }

    public function destroy(int $id): void
    {
        $this->findOrFail($id);
        Aviso::eliminar($id);
        $this->ok('Aviso eliminado.');
        $this->redirect('/admin/avisos');
    }

    private function form(?array $aviso): void
    {
        $this->view('admin/avisos/form', [
            'titulo'     => $aviso ? 'Editar aviso' : 'Nuevo aviso',
            'registro'   => $aviso,
            'categorias' => Categoria::opciones(),
        ], 'admin');
    }

    private function findOrFail(int $id): array
    {
        return Aviso::find($id) ?? $this->notFound();
    }

    private function collect(): array
    {
        $d = [];
        foreach (['titulo', 'categoria_id', 'resumen', 'contenido', 'fecha_publicacion', 'fecha_expiracion'] as $k) {
            $d[$k] = $this->post($k);
        }
        $d['publicado'] = $this->flag('publicado');
        return $d;
    }

    private function check(array $data, string $back): void
    {
        $errors = Validator::run($data, self::RULES, self::LABELS);
        if (!isset($errors['categoria_id']) && !Categoria::existe((int) $data['categoria_id'])) {
            $errors['categoria_id'] = 'Selecciona una categoría válida.';
        }
        if (!isset($errors['fecha_expiracion']) && $data['fecha_expiracion'] !== ''
            && !isset($errors['fecha_publicacion']) && $data['fecha_expiracion'] < $data['fecha_publicacion']) {
            $errors['fecha_expiracion'] = 'La expiración no puede ser anterior a la publicación.';
        }
        if ($errors) {
            $this->fail($back, $errors, $data);
        }
    }

    private function clean(array $d): array
    {
        return [
            'categoria_id'      => (int) $d['categoria_id'],
            'titulo'            => $d['titulo'],
            'resumen'           => $this->nullable($d['resumen']),
            'contenido'         => $d['contenido'],
            'publicado'         => $d['publicado'],
            'fecha_publicacion' => $d['fecha_publicacion'],
            'fecha_expiracion'  => $this->nullable($d['fecha_expiracion']),
        ];
    }
}
