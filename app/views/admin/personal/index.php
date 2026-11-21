<?php /** @var array $personal */
partial('page_header', ['texto' => 'Registra y administra al personal que aparece en el sitio público.', 'boton' => 'Registrar personal', 'enlace' => '/admin/personal/crear']);
?>
<div class="card table-card">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Nombre</th><th>Cargo</th><th>Grado / grupo</th><th>Orden</th><th>Estado</th><th class="actions-col">Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($personal as $p): ?>
                <tr>
                    <td data-label="Nombre"><strong><?= e($p['nombre']) ?></strong></td>
                    <td data-label="Cargo"><?= e($p['cargo']) ?></td>
                    <td data-label="Grado / grupo"><?= e($p['grado_grupo'] ?: '—') ?></td>
                    <td data-label="Orden"><?= (int) $p['orden'] ?></td>
                    <td data-label="Estado"><?php partial('estado', ['on' => (bool) $p['activo']]); ?></td>
                    <td data-label="Acciones"><?php partial('row_actions', [
                        'base' => '/admin/personal', 'id' => (int) $p['id'], 'nombre' => $p['nombre'],
                        'toggle' => $p['activo'] ? 'Desactivar' : 'Activar',
                    ]); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$personal): ?><tr><td colspan="6" class="muted">No hay registros.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
