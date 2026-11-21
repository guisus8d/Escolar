<?php partial('page_header', ['texto' => 'Cambia la contraseña de tu cuenta.']); ?>
<form method="post" action="<?= e(url('/admin/cuenta')) ?>" class="card form form-narrow" novalidate>
    <?= csrf_field() ?>
    <?= form_field(['name' => 'current_password', 'label' => 'Contraseña actual', 'type' => 'password', 'required' => true, 'autocomplete' => 'current-password']) ?>
    <?= form_field(['name' => 'password', 'label' => 'Contraseña nueva', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'help' => 'Mínimo 10 caracteres.']) ?>
    <?= form_field(['name' => 'password_confirmation', 'label' => 'Confirmar contraseña nueva', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password']) ?>
    <?php partial('form_actions', ['cancelar' => '/admin', 'texto' => 'Actualizar contraseña']); ?>
</form>
