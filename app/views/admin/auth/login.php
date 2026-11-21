<h1>Iniciar sesión</h1>
<p class="muted">Acceso exclusivo para personal autorizado.</p>
<form method="post" action="<?= e(url('/admin/login')) ?>" class="form" novalidate>
    <?= csrf_field() ?>
    <?= form_field(['name' => 'email', 'label' => 'Correo electrónico', 'type' => 'email', 'required' => true, 'autocomplete' => 'username']) ?>
    <?= form_field(['name' => 'password', 'label' => 'Contraseña', 'type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
    <button class="btn btn-primary btn-block" type="submit">Entrar</button>
</form>
