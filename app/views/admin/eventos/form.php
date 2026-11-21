<?php /** @var array|null $registro */
$r = $registro ?? [];
$action = $registro ? '/admin/eventos/' . (int) $registro['id'] : '/admin/eventos';
?>
<form method="post" action="<?= e(url($action)) ?>" class="card form" novalidate>
    <?= csrf_field() ?>
    <?= form_field(['name' => 'titulo', 'label' => 'Título del evento', 'value' => $r['titulo'] ?? '', 'required' => true, 'maxlength' => 180]) ?>
    <div class="form-grid">
        <?= form_field(['name' => 'fecha_inicio', 'label' => 'Fecha de inicio', 'type' => 'date', 'value' => $r['fecha_inicio'] ?? '', 'required' => true]) ?>
        <?= form_field(['name' => 'fecha_fin', 'label' => 'Fecha de fin (opcional)', 'type' => 'date', 'value' => $r['fecha_fin'] ?? '']) ?>
        <?= form_field(['name' => 'hora_inicio', 'label' => 'Hora (opcional)', 'type' => 'time', 'value' => $r['hora_inicio'] ?? '']) ?>
        <?= form_field(['name' => 'lugar', 'label' => 'Lugar (opcional)', 'value' => $r['lugar'] ?? '', 'maxlength' => 150]) ?>
    </div>
    <?= form_field(['name' => 'descripcion', 'label' => 'Descripción (opcional)', 'type' => 'textarea', 'rows' => 4, 'value' => $r['descripcion'] ?? '', 'maxlength' => 5000]) ?>
    <?= form_field(['name' => 'publicado', 'label' => 'Visible en el sitio público', 'type' => 'checkbox', 'value' => $registro ? (int) $r['publicado'] : 1]) ?>
    <?php partial('form_actions', ['cancelar' => '/admin/eventos']); ?>
</form>
