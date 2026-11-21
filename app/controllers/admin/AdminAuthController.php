<?php
declare(strict_types=1);

final class AdminAuthController extends Controller
{
    public function loginForm(): void
    {
        if (Usuario::contar() === 0) {
            $this->redirect('/admin/instalar');
        }
        if (Auth::check()) {
            $this->redirect('/admin');
        }
        $this->view('admin/auth/login', ['titulo' => 'Iniciar sesión'], 'auth');
    }

    public function login(): void
    {
        $email = $this->post('email');
        [$ok, $message] = Auth::attempt($email, (string) ($_POST['password'] ?? ''));
        if (!$ok) {
            Flash::set('error', $message);
            Flash::set('old', ['email' => $email]);
            $this->redirect('/admin/login');
        }
        $this->redirect('/admin');
    }

    public function logout(): void
    {
        Auth::logout();
        Flash::set('ok', 'Sesión cerrada correctamente.');
        $this->redirect('/admin/login');
    }

    /** Creación del primer administrador (solo mientras no exista ningún usuario). */
    public function installForm(): void
    {
        if (Usuario::contar() > 0) {
            $this->redirect('/admin/login');
        }
        $this->view('admin/auth/install', ['titulo' => 'Crear administrador'], 'auth');
    }

    public function install(): void
    {
        if (Usuario::contar() > 0) {
            $this->redirect('/admin/login');
        }
        $data = ['nombre' => $this->post('nombre'), 'email' => $this->post('email')];
        $errors = $this->validatePassword(Validator::run($data, [
            'nombre' => 'required|max:120',
            'email'  => 'required|email|max:150',
        ], ['nombre' => 'El nombre', 'email' => 'El correo']));
        if ($errors) {
            $this->fail('/admin/instalar', $errors, $data);
        }
        $rol = (int) Database::value("SELECT id FROM roles WHERE nombre = 'administrador'");
        Usuario::crear([
            'rol_id' => $rol, 'nombre' => $data['nombre'], 'email' => $data['email'],
            'password_hash' => password_hash((string) $_POST['password'], PASSWORD_DEFAULT), 'activo' => 1,
        ]);
        Flash::set('ok', 'Administrador creado. Ya puedes iniciar sesión.');
        $this->redirect('/admin/login');
    }

    /** Cambio de contraseña de la cuenta en sesión. */
    public function passwordForm(): void
    {
        $this->view('admin/auth/password', ['titulo' => 'Mi contraseña'], 'admin');
    }

    public function passwordUpdate(): void
    {
        $user = Auth::user();
        $errors = $this->validatePassword([]);
        if (!password_verify((string) ($_POST['current_password'] ?? ''), $user['password_hash'])) {
            $errors['current_password'] = 'La contraseña actual no es correcta.';
        }
        if ($errors) {
            $this->fail('/admin/cuenta', $errors);
        }
        Usuario::cambiarPassword((int) $user['id'], password_hash((string) $_POST['password'], PASSWORD_DEFAULT));
        $this->ok('Contraseña actualizada.');
        $this->redirect('/admin/cuenta');
    }

    /** Reglas de contraseña nueva (mínimo 10 caracteres, confirmación). */
    public static function validatePassword(array $errors): array
    {
        $pass = (string) ($_POST['password'] ?? '');
        if (mb_strlen($pass) < 10) {
            $errors['password'] = 'La contraseña debe tener al menos 10 caracteres.';
        } elseif (mb_strlen($pass) > 200) {
            $errors['password'] = 'La contraseña es demasiado larga.';
        } elseif ($pass !== (string) ($_POST['password_confirmation'] ?? '')) {
            $errors['password_confirmation'] = 'La confirmación no coincide.';
        }
        return $errors;
    }
}
