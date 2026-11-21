<?php /** @var array|null $registro */ /** @var array $cargos */
$r = $registro ?? [];
$action = $registro ? '/admin/personal/' . (int) $registro['id'] : '/admin/personal';
?>
<form method="post" action="<?= e(url($action)) ?>" class="card form" novalidate>
    <?= csrf_field() ?>
    <div class="form-grid">
        <?= form_field(['name' => 'nombre', 'label' => 'Nombre completo', 'value' => $r['nombre'] ?? '', 'required' => true, 'maxlength' => 150]) ?>
        <?= form_field(['name' => 'cargo_id', 'label' => 'Cargo', 'type' => 'select', 'options' => ['' => 'Selecciona…'] + $cargos, 'value' => $r['cargo_id'] ?? '', 'required' => true]) ?>
        <?= form_field(['name' => 'grado_grupo', 'label' => 'Grado y grupo (opcional)', 'value' => $r['grado_grupo'] ?? '', 'maxlength' => 60, 'help' => 'Solo se muestra si lo completas.']) ?>
        <?= form_field(['name' => 'orden', 'label' => 'Orden de aparición', 'type' => 'number', 'value' => $r['orden'] ?? 0, 'min' => 0, 'help' => 'Menor número aparece primero.']) ?>
        <?= form_field(['name' => 'correo', 'label' => 'Correo (opcional)', 'type' => 'email', 'value' => $r['correo'] ?? '', 'maxlength' => 150]) ?>
        <?= form_field(['name' => 'telefono', 'label' => 'Teléfono (opcional)', 'value' => $r['telefono'] ?? '', 'maxlength' => 20]) ?>
    </div>
    <?= form_field(['name' => 'activo', 'label' => 'Activo (visible en el sitio público)', 'type' => 'checkbox', 'value' => $registro ? (int) $r['activo'] : 1]) ?>
    <?php partial('form_actions', ['cancelar' => '/admin/personal']); ?>
</form>
