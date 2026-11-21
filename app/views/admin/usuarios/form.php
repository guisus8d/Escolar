<?php /** @var array|null $usuario */ /** @var array $roles */
$u = $usuario ?? [];
$action = $usuario ? '/admin/usuarios/' . (int) $usuario['id'] : '/admin/usuarios';
?>
<form method="post" action="<?= e(url($action)) ?>" class="card form form-narrow" novalidate>
    <?= csrf_field() ?>
    <?= form_field(['name' => 'nombre', 'label' => 'Nombre completo', 'value' => $u['nombre'] ?? '', 'required' => true, 'maxlength' => 120]) ?>
    <?= form_field(['name' => 'email', 'label' => 'Correo electrónico', 'type' => 'email', 'value' => $u['email'] ?? '', 'required' => true, 'maxlength' => 150]) ?>
    <?= form_field(['name' => 'rol_id', 'label' => 'Rol', 'type' => 'select', 'options' => $roles, 'value' => $u['rol_id'] ?? 2, 'required' => true]) ?>
    <?php if (!$usuario): ?>
        <?= form_field(['name' => 'password', 'label' => 'Contraseña', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'help' => 'Mínimo 10 caracteres.']) ?>
        <?= form_field(['name' => 'password_confirmation', 'label' => 'Confirmar contraseña', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password']) ?>
    <?php endif; ?>
    <?= form_field(['name' => 'activo', 'label' => 'Cuenta activa (puede iniciar sesión)', 'type' => 'checkbox', 'value' => $usuario ? (int) $u['activo'] : 1]) ?>
    <?php partial('form_actions', ['cancelar' => '/admin/usuarios']); ?>
</form>
