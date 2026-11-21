<?php
declare(strict_types=1);

final class AdminEventosController extends Controller
{
    private const RULES = [
        'titulo'       => 'required|max:180',
        'descripcion'  => 'max:5000',
        'fecha_inicio' => 'required|date',
        'fecha_fin'    => 'date',
        'hora_inicio'  => 'time',
        'lugar'        => 'max:150',
    ];
    private const LABELS = [
        'titulo' => 'El título', 'descripcion' => 'La descripción', 'fecha_inicio' => 'La fecha de inicio',
        'fecha_fin' => 'La fecha de fin', 'hora_inicio' => 'La hora', 'lugar' => 'El lugar',
    ];

    public function index(): void
    {
        $this->view('admin/eventos/index', ['titulo' => 'Eventos', 'eventos' => Evento::todos()], 'admin');
    }

    public function create(): void
    {
        $this->view('admin/eventos/form', ['titulo' => 'Nuevo evento', 'registro' => null], 'admin');
    }

    public function edit(int $id): void
    {
        $this->view('admin/eventos/form', ['titulo' => 'Editar evento', 'registro' => $this->findOrFail($id)], 'admin');
    }

    public function store(): void
    {
        $data = $this->collect();
        $this->check($data, '/admin/eventos/crear');
        Evento::crear($this->clean($data), (int) Auth::user()['id']);
        $this->ok('Evento creado.');
        $this->redirect('/admin/eventos');
    }

    public function update(int $id): void
    {
        $this->findOrFail($id);
        $data = $this->collect();
        $this->check($data, "/admin/eventos/$id/editar");
        Evento::actualizar($id, $this->clean($data));
        $this->ok('Evento actualizado.');
        $this->redirect('/admin/eventos');
    }

    public function toggle(int $id): void
    {
        $e = $this->findOrFail($id);
        Evento::alternar($id);
        $this->ok($e['publicado'] ? 'Evento ocultado del sitio.' : 'Evento publicado.');
        $this->redirect('/admin/eventos');
    }

    public function destroy(int $id): void
    {
        $this->findOrFail($id);
        Evento::eliminar($id);
        $this->ok('Evento eliminado.');
        $this->redirect('/admin/eventos');
    }

    private function findOrFail(int $id): array
    {
        $e = Evento::find($id) ?? $this->notFound();
        $e['hora_inicio'] = $e['hora_inicio'] ? substr((string) $e['hora_inicio'], 0, 5) : '';
        return $e;
    }

    private function collect(): array
    {
        $d = [];
        foreach (array_keys(self::RULES) as $k) {
            $d[$k] = $this->post($k);
        }
        $d['publicado'] = $this->flag('publicado');
        return $d;
    }

    private function check(array $data, string $back): void
    {
        $errors = Validator::run($data, self::RULES, self::LABELS);
        if (!isset($errors['fecha_fin']) && !isset($errors['fecha_inicio']) && $data['fecha_fin'] !== '' && $data['fecha_fin'] < $data['fecha_inicio']) {
            $errors['fecha_fin'] = 'La fecha de fin no puede ser anterior al inicio.';
        }
        if ($errors) {
            $this->fail($back, $errors, $data);
        }
    }

    private function clean(array $d): array
    {
        return [
            'titulo'       => $d['titulo'],
            'descripcion'  => $this->nullable($d['descripcion']),
            'fecha_inicio' => $d['fecha_inicio'],
            'fecha_fin'    => $this->nullable($d['fecha_fin']),
            'hora_inicio'  => $this->nullable($d['hora_inicio']),
            'lugar'        => $this->nullable($d['lugar']),
            'publicado'    => $d['publicado'],
        ];
    }
}
