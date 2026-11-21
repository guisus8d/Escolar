<?php
declare(strict_types=1);

final class AdminPersonalController extends Controller
{
    private const RULES = [
        'nombre'      => 'required|max:150',
        'cargo_id'    => 'required|int',
        'grado_grupo' => 'max:60',
        'correo'      => 'email|max:150',
        'telefono'    => 'phone',
        'orden'       => 'int',
    ];
    private const LABELS = [
        'nombre' => 'El nombre', 'cargo_id' => 'El cargo', 'grado_grupo' => 'Grado y grupo',
        'correo' => 'El correo', 'telefono' => 'El teléfono', 'orden' => 'El orden',
    ];

    public function index(): void
    {
        $this->view('admin/personal/index', ['titulo' => 'Personal', 'personal' => Personal::todos()], 'admin');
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
        $this->check($data, '/admin/personal/crear');
        Personal::crear($this->clean($data));
        $this->ok('Registro de personal creado.');
        $this->redirect('/admin/personal');
    }

    public function update(int $id): void
    {
        $this->findOrFail($id);
        $data = $this->collect();
        $this->check($data, "/admin/personal/$id/editar");
        Personal::actualizar($id, $this->clean($data));
        $this->ok('Registro actualizado.');
        $this->redirect('/admin/personal');
    }

    public function toggle(int $id): void
    {
        $p = $this->findOrFail($id);
        Personal::alternar($id);
        $this->ok($p['activo'] ? 'Registro desactivado (ya no se muestra en el sitio).' : 'Registro activado.');
        $this->redirect('/admin/personal');
    }

    public function destroy(int $id): void
    {
        $this->findOrFail($id);
        Personal::eliminar($id);
        $this->ok('Registro eliminado.');
        $this->redirect('/admin/personal');
    }

    private function form(?array $registro): void
    {
        $this->view('admin/personal/form', [
            'titulo'   => $registro ? 'Editar personal' : 'Registrar personal',
            'registro' => $registro,
            'cargos'   => Cargo::opciones(),
        ], 'admin');
    }

    private function findOrFail(int $id): array
    {
        return Personal::find($id) ?? $this->notFound();
    }

    private function collect(): array
    {
        $d = [];
        foreach (['nombre', 'cargo_id', 'grado_grupo', 'correo', 'telefono', 'orden'] as $k) {
            $d[$k] = $this->post($k);
        }
        $d['activo'] = $this->flag('activo');
        return $d;
    }

    private function check(array $data, string $back): void
    {
        $errors = Validator::run($data, self::RULES, self::LABELS);
        if (!isset($errors['cargo_id']) && !Cargo::existe((int) $data['cargo_id'])) {
            $errors['cargo_id'] = 'Selecciona un cargo válido.';
        }
        if ($errors) {
            $this->fail($back, $errors, $data);
        }
    }

    private function clean(array $d): array
    {
        return [
            'nombre'      => $d['nombre'],
            'cargo_id'    => (int) $d['cargo_id'],
            'grado_grupo' => $this->nullable($d['grado_grupo']),
            'correo'      => $this->nullable($d['correo']),
            'telefono'    => $this->nullable($d['telefono']),
            'orden'       => max(0, (int) $d['orden']),
            'activo'      => $d['activo'],
        ];
    }
}
