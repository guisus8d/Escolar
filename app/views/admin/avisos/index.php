<?php /** @var array $avisos */
partial('page_header', ['texto' => 'Comunicados y noticias del sitio público.', 'boton' => 'Nuevo aviso', 'enlace' => '/admin/avisos/crear']);
?>
<div class="card table-card">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Título</th><th>Categoría</th><th>Publicación</th><th>Expira</th><th>Estado</th><th class="actions-col">Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($avisos as $a): ?>
                <tr>
                    <td data-label="Título"><strong><?= e($a['titulo']) ?></strong></td>
                    <td data-label="Categoría"><?= e($a['categoria']) ?></td>
                    <td data-label="Publicación"><?= e(fecha_es($a['fecha_publicacion'], true)) ?></td>
                    <td data-label="Expira"><?= $a['fecha_expiracion'] ? e(fecha_es($a['fecha_expiracion'], true)) : '—' ?></td>
                    <td data-label="Estado"><?php partial('estado', ['on' => (bool) $a['publicado'], 'si' => 'Publicado', 'no' => 'Borrador']); ?></td>
                    <td data-label="Acciones"><?php partial('row_actions', [
                        'base' => '/admin/avisos', 'id' => (int) $a['id'], 'nombre' => $a['titulo'],
                        'toggle' => $a['publicado'] ? 'Despublicar' : 'Publicar',
                    ]); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$avisos): ?><tr><td colspan="6" class="muted">Aún no hay avisos.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
