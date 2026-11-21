<?php /** @var array $usuarios */ /** @var int $yo */
partial('page_header', ['texto' => 'Cuentas con acceso al panel. Los administradores pueden gestionar todo; los editores no ven Configuración ni Usuarios.', 'boton' => 'Nuevo usuario', 'enlace' => '/admin/usuarios/crear']);
?>
<div class="card table-card">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Último acceso</th><th>Estado</th><th class="actions-col">Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($usuarios as $u): $id = (int) $u['id']; ?>
                <tr>
                    <td data-label="Nombre"><strong><?= e($u['nombre']) ?></strong><?= $id === $yo ? ' <span class="badge badge-info">Tú</span>' : '' ?></td>
                    <td data-label="Correo"><?= e($u['email']) ?></td>
                    <td data-label="Rol"><?= e(ucfirst($u['rol'])) ?></td>
                    <td data-label="Último acceso"><?= $u['ultimo_acceso'] ? e(fecha_es($u['ultimo_acceso'], true)) : '—' ?></td>
                    <td data-label="Estado"><?php partial('estado', ['on' => (bool) $u['activo']]); ?></td>
                    <td data-label="Acciones"><?php partial('row_actions', [
                        'base' => '/admin/usuarios', 'id' => $id, 'nombre' => $u['nombre'], 'password' => true, 'borrar' => $id !== $yo,
                    ]); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
