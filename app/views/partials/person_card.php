<?php /** @var array $p */
$partes = preg_split('/\s+/', trim($p['nombre']));
$iniciales = mb_strtoupper(mb_substr($partes[0], 0, 1) . (count($partes) > 1 ? mb_substr(end($partes), 0, 1) : ''));
?>
<article class="card person-card">
    <div class="avatar" aria-hidden="true"><?= e($iniciales) ?></div>
    <h3><?= e($p['nombre']) ?></h3>
    <p class="role"><?= e($p['cargo']) ?></p>
    <?php if ($p['grado_grupo']): ?><p class="detail"><?= e($p['grado_grupo']) ?></p><?php endif; ?>
</article>
