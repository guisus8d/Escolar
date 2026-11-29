<?php /** @var array $ev */
$t = strtotime($ev['fecha_inicio']);
?>
<li class="event" data-reveal>
    <div class="event-date" aria-hidden="true">
        <strong><?= (int) date('j', $t) ?></strong>
        <span><?= e(mb_substr(MESES_ES[(int) date('n', $t)], 0, 3)) ?></span>
    </div>
    <div class="event-body">
        <?php if (!empty($ev['imagen'])): ?><a href="<?= e(img_url('galeria/' . $ev['imagen'])) ?>" class="event-img" target="_blank" rel="noopener"><img src="<?= e(img_url('galeria/' . $ev['imagen'])) ?>" alt="<?= e($ev['titulo']) ?>" loading="lazy"></a><?php endif; ?>
        <strong><?= e($ev['titulo']) ?></strong>
        <small>
            <?= e(fecha_es($ev['fecha_inicio'])) ?>
            <?php if ($ev['fecha_fin'] && $ev['fecha_fin'] !== $ev['fecha_inicio']): ?> al <?= e(fecha_es($ev['fecha_fin'])) ?><?php endif; ?>
            <?php if ($ev['hora_inicio']): ?> · <?= e(substr((string) $ev['hora_inicio'], 0, 5)) ?> h<?php endif; ?>
            <?php if ($ev['lugar']): ?> · <?= e($ev['lugar']) ?><?php endif; ?>
        </small>
        <?php if ($ev['descripcion']): ?><p><?= e(excerpt($ev['descripcion'], 140)) ?></p><?php endif; ?>
    </div>
</li>
