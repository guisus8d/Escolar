<?php
declare(strict_types=1);

final class AdminUsuariosController extends Controller
{
    private const RULES = ['nombre' => 'required|max:120', 'email' => 'required|email|max:150', 'rol_id' => 'required|int'];
    private const LABELS = ['nombre' => 'El nombre', 'email' => 'El correo', 'rol_id' => 'El rol'];

    public function index(): void
    {
        $this->view('admin/usuarios/index', [
            'titulo'   => 'Usuarios',
            'usuarios' => Usuario::todos(),
            'yo'       => (int) Auth::user()['id'],
        ], 'admin');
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
        $errors = $this->check($data, null);
        $errors = AdminAuthController::validatePassword($errors);
        if ($errors) {
            $this->fail('/admin/usuarios/crear', $errors, $data);
        }
        Usuario::crear([
            'rol_id' => (int) $data['rol_id'], 'nombre' => $data['nombre'], 'email' => $data['email'],
            'password_hash' => password_hash((string) $_POST['password'], PASSWORD_DEFAULT), 'activo' => $data['activo'],
        ]);
        $this->ok('Usuario creado.');
        $this->redirect('/admin/usuarios');
    }

    public function update(int $id): void
    {
        $u = $this->findOrFail($id);
        $data = $this->collect();
        $errors = $this->check($data, $id);
        // Protecciones: no quitarse el acceso a uno mismo ni dejar el sistema sin administradores
        $esAdmin = $u['rol'] === 'administrador';
        $seguiraAdmin = $this->rolNombre((int) $data['rol_id']) === 'administrador' && $data['activo'] === 1;
        if ($esAdmin && !$seguiraAdmin && Usuario::contarAdminsActivos($id) === 0) {
            $errors['rol_id'] = 'Debe quedar al menos un administrador activo.';
        }
        if ($id === (int) Auth::user()['id'] && $data['activo'] === 0) {
            $errors['activo'] = 'No puedes desactivar tu propia cuenta.';
        }
        if ($errors) {
            $this->fail("/admin/usuarios/$id/editar", $errors, $data);
        }
        Usuario::actualizar($id, [
            'rol_id' => (int) $data['rol_id'], 'nombre' => $data['nombre'], 'email' => $data['email'], 'activo' => $data['activo'],
        ]);
        $this->ok('Usuario actualizado.');
        $this->redirect('/admin/usuarios');
    }

    public function passwordForm(int $id): void
    {
        $this->view('admin/usuarios/password', ['titulo' => 'Cambiar contraseña', 'usuario' => $this->findOrFail($id)], 'admin');
    }

    public function passwordUpdate(int $id): void
    {
        $this->findOrFail($id);
        $errors = AdminAuthController::validatePassword([]);
        if ($errors) {
            $this->fail("/admin/usuarios/$id/password", $errors);
        }
        Usuario::cambiarPassword($id, password_hash((string) $_POST['password'], PASSWORD_DEFAULT));
        $this->ok('Contraseña actualizada.');
        $this->redirect('/admin/usuarios');
    }

    public function destroy(int $id): void
    {
        $u = $this->findOrFail($id);
        if ($id === (int) Auth::user()['id']) {
            Flash::set('error', 'No puedes eliminar tu propia cuenta.');
            $this->redirect('/admin/usuarios');
        }
        if ($u['rol'] === 'administrador' && Usuario::contarAdminsActivos($id) === 0) {
            Flash::set('error', 'Debe quedar al menos un administrador activo.');
            $this->redirect('/admin/usuarios');
        }
        Usuario::eliminar($id);
        $this->ok('Usuario eliminado.');
        $this->redirect('/admin/usuarios');
    }

    private function form(?array $usuario): void
    {
        $roles = [];
        foreach (Usuario::roles() as $r) {
            $roles[$r['id']] = ucfirst($r['nombre']);
        }
        $this->view('admin/usuarios/form', [
            'titulo'  => $usuario ? 'Editar usuario' : 'Nuevo usuario',
            'usuario' => $usuario,
            'roles'   => $roles,
        ], 'admin');
    }

    private function findOrFail(int $id): array
    {
        return Usuario::find($id) ?? $this->notFound();
    }

    private function collect(): array
    {
        $d = ['nombre' => $this->post('nombre'), 'email' => $this->post('email'), 'rol_id' => $this->post('rol_id')];
        $d['activo'] = $this->flag('activo');
        return $d;
    }

    private function check(array $data, ?int $id): array
    {
        $errors = Validator::run($data, self::RULES, self::LABELS);
        if (!isset($errors['email']) && Usuario::emailExiste($data['email'], $id)) {
            $errors['email'] = 'Ya existe un usuario con ese correo.';
        }
        if (!isset($errors['rol_id']) && $this->rolNombre((int) $data['rol_id']) === null) {
            $errors['rol_id'] = 'Selecciona un rol válido.';
        }
        return $errors;
    }

    private function rolNombre(int $id): ?string
    {
        $v = Database::value('SELECT nombre FROM roles WHERE id = ?', [$id]);
        return $v === null ? null : (string) $v;
    }
}
