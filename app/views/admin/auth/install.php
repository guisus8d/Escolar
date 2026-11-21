<h1>Crear administrador</h1>
<p class="muted">Aún no existe ningún usuario. Crea la cuenta principal del panel. Esta pantalla se desactiva en cuanto exista un usuario.</p>
<form method="post" action="<?= e(url('/admin/instalar')) ?>" class="form" novalidate>
    <?= csrf_field() ?>
    <?= form_field(['name' => 'nombre', 'label' => 'Nombre completo', 'required' => true, 'maxlength' => 120, 'autocomplete' => 'name']) ?>
    <?= form_field(['name' => 'email', 'label' => 'Correo electrónico', 'type' => 'email', 'required' => true, 'autocomplete' => 'username']) ?>
    <?= form_field(['name' => 'password', 'label' => 'Contraseña', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'help' => 'Mínimo 10 caracteres.']) ?>
    <?= form_field(['name' => 'password_confirmation', 'label' => 'Confirmar contraseña', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password']) ?>
    <button class="btn btn-primary btn-block" type="submit">Crear administrador</button>
</form>
