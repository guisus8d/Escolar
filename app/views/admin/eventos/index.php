<?php /** @var array $eventos */
partial('page_header', ['texto' => 'Fechas importantes que se muestran junto a los avisos.', 'boton' => 'Nuevo evento', 'enlace' => '/admin/eventos/crear']);
?>
<div class="card table-card">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Evento</th><th>Fecha</th><th>Lugar</th><th>Estado</th><th class="actions-col">Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($eventos as $ev): ?>
                <tr>
                    <td data-label="Evento"><strong><?= e($ev['titulo']) ?></strong></td>
                    <td data-label="Fecha"><?= e(fecha_es($ev['fecha_inicio'], true)) ?><?= $ev['fecha_fin'] ? ' – ' . e(fecha_es($ev['fecha_fin'], true)) : '' ?></td>
                    <td data-label="Lugar"><?= e($ev['lugar'] ?: '—') ?></td>
                    <td data-label="Estado"><?php partial('estado', ['on' => (bool) $ev['publicado'], 'si' => 'Visible', 'no' => 'Oculto']); ?></td>
                    <td data-label="Acciones"><?php partial('row_actions', [
                        'base' => '/admin/eventos', 'id' => (int) $ev['id'], 'nombre' => $ev['titulo'],
                        'toggle' => $ev['publicado'] ? 'Ocultar' : 'Publicar',
                    ]); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$eventos): ?><tr><td colspan="5" class="muted">Aún no hay eventos.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
