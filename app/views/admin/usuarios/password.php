<?php /** @var array $usuario */ ?>
<?php partial('page_header', ['texto' => 'Nueva contraseña para ' . $usuario['nombre'] . ' (' . $usuario['email'] . ').']); ?>
<form method="post" action="<?= e(url('/admin/usuarios/' . (int) $usuario['id'] . '/password')) ?>" class="card form form-narrow" novalidate>
    <?= csrf_field() ?>
    <?= form_field(['name' => 'password', 'label' => 'Contraseña nueva', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'help' => 'Mínimo 10 caracteres. También desbloquea la cuenta.']) ?>
    <?= form_field(['name' => 'password_confirmation', 'label' => 'Confirmar contraseña', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password']) ?>
    <?php partial('form_actions', ['cancelar' => '/admin/usuarios', 'texto' => 'Actualizar contraseña']); ?>
</form>
