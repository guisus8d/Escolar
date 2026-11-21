<?php /** @var array|null $registro */ /** @var array $categorias */
$r = $registro ?? [];
$action = $registro ? '/admin/avisos/' . (int) $registro['id'] : '/admin/avisos';
?>
<form method="post" action="<?= e(url($action)) ?>" class="card form" novalidate>
    <?= csrf_field() ?>
    <?= form_field(['name' => 'titulo', 'label' => 'Título', 'value' => $r['titulo'] ?? '', 'required' => true, 'maxlength' => 180]) ?>
    <div class="form-grid">
        <?= form_field(['name' => 'categoria_id', 'label' => 'Categoría', 'type' => 'select', 'options' => ['' => 'Selecciona…'] + $categorias, 'value' => $r['categoria_id'] ?? '', 'required' => true]) ?>
        <?= form_field(['name' => 'fecha_publicacion', 'label' => 'Fecha de publicación', 'type' => 'date', 'value' => $r['fecha_publicacion'] ?? date('Y-m-d'), 'required' => true]) ?>
        <?= form_field(['name' => 'fecha_expiracion', 'label' => 'Fecha de expiración (opcional)', 'type' => 'date', 'value' => $r['fecha_expiracion'] ?? '', 'help' => 'Después de esta fecha el aviso deja de mostrarse.']) ?>
    </div>
    <?= form_field(['name' => 'resumen', 'label' => 'Resumen (opcional)', 'type' => 'textarea', 'rows' => 2, 'value' => $r['resumen'] ?? '', 'maxlength' => 300, 'help' => 'Texto corto para las tarjetas. Máximo 300 caracteres.']) ?>
    <?= form_field(['name' => 'contenido', 'label' => 'Contenido', 'type' => 'textarea', 'rows' => 10, 'value' => $r['contenido'] ?? '', 'required' => true, 'help' => 'Separa los párrafos con una línea en blanco.']) ?>
    <?= form_field(['name' => 'publicado', 'label' => 'Publicar en el sitio', 'type' => 'checkbox', 'value' => $registro ? (int) $r['publicado'] : 0]) ?>
    <?php partial('form_actions', ['cancelar' => '/admin/avisos']); ?>
</form>
