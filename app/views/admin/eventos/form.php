<?php /** @var array|null $registro */
$r = $registro ?? [];
$action = $registro ? '/admin/eventos/' . (int) $registro['id'] : '/admin/eventos';
?>
<form method="post" action="<?= e(url($action)) ?>" class="card form" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <?= form_field(['name' => 'titulo', 'label' => 'Título del evento', 'value' => $r['titulo'] ?? '', 'required' => true, 'maxlength' => 180]) ?>
    <div class="form-grid">
        <?= form_field(['name' => 'fecha_inicio', 'label' => 'Fecha de inicio', 'type' => 'date', 'value' => $r['fecha_inicio'] ?? '', 'required' => true]) ?>
        <?= form_field(['name' => 'fecha_fin', 'label' => 'Fecha de fin (opcional)', 'type' => 'date', 'value' => $r['fecha_fin'] ?? '']) ?>
        <?= form_field(['name' => 'hora_inicio', 'label' => 'Hora (opcional)', 'type' => 'time', 'value' => $r['hora_inicio'] ?? '']) ?>
        <?= form_field(['name' => 'lugar', 'label' => 'Lugar (opcional)', 'value' => $r['lugar'] ?? '', 'maxlength' => 150]) ?>
    </div>
    <?= form_field(['name' => 'descripcion', 'label' => 'Descripción (opcional)', 'type' => 'textarea', 'rows' => 4, 'value' => $r['descripcion'] ?? '', 'maxlength' => 5000]) ?>
    <div class="field">
        <label for="imagen">Imagen del evento (opcional)</label>
        <?php if (!empty($r['imagen'])): ?>
            <img src="<?= e(img_url('galeria/' . $r['imagen'])) ?>" alt="Imagen actual del evento" style="max-width:220px;border-radius:10px;margin-bottom:.6rem">
            <label class="check"><input type="checkbox" name="quitar_imagen" value="1"> Quitar la imagen actual</label>
        <?php endif; ?>
        <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp">
        <span class="help">Se muestra con el evento y también se guarda en la galería.</span>
    </div>
    <?= form_field(['name' => 'publicado', 'label' => 'Visible en el sitio público', 'type' => 'checkbox', 'value' => $registro ? (int) $r['publicado'] : 1]) ?>
    <?php partial('form_actions', ['cancelar' => '/admin/eventos']); ?>
</form>
