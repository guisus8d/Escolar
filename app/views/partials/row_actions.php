<?php
/**
 * Acciones de una fila de tabla del panel.
 * @var string $base      ej. '/admin/personal'
 * @var int    $id
 * @var string|null $toggle  texto del botón activar/desactivar (null = sin botón)
 * @var string $nombre    texto para la confirmación de borrado
 * @var bool|null $editar
 */
?>
<div class="row-actions">
    <?php if ($editar ?? true): ?><a class="btn btn-outline btn-sm" href="<?= e(url("$base/$id/editar")) ?>">Editar</a><?php endif; ?>
    <?php if (!empty($toggle)): ?>
        <form method="post" action="<?= e(url("$base/$id/estado")) ?>"><?= csrf_field() ?>
            <button class="btn btn-outline btn-sm" type="submit"><?= e($toggle) ?></button>
        </form>
    <?php endif; ?>
    <?php if (!empty($password)): ?><a class="btn btn-outline btn-sm" href="<?= e(url("$base/$id/password")) ?>">Contraseña</a><?php endif; ?>
    <?php if (($borrar ?? true)): ?>
        <form method="post" action="<?= e(url("$base/$id/eliminar")) ?>" data-confirm="¿Eliminar «<?= e($nombre) ?>»? Esta acción no se puede deshacer."><?= csrf_field() ?>
            <button class="btn btn-danger btn-sm" type="submit">Eliminar</button>
        </form>
    <?php endif; ?>
</div>
