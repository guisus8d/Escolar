<?php /** @var array $aviso */ ?>
<section class="section">
    <div class="container narrow">
        <p><a class="back-link" href="<?= e(url('/avisos')) ?>"><?= icon('arrow', 'icon icon-flip') ?> Volver a avisos</a></p>
        <article class="article prose">
            <div class="meta">
                <span class="tag"><?= e($aviso['categoria']) ?></span>
                <time datetime="<?= e($aviso['fecha_publicacion']) ?>"><?= icon('calendar') ?><?= e(fecha_es($aviso['fecha_publicacion'])) ?></time>
            </div>
            <h1><?= e($aviso['titulo']) ?></h1>
            <?php if ($aviso['resumen']): ?><p class="lead"><?= e($aviso['resumen']) ?></p><?php endif; ?>
            <?= paragraphs($aviso['contenido']) ?>
            <?php if ($aviso['fecha_expiracion']): ?>
                <p class="muted small">Vigente hasta el <?= e(fecha_es($aviso['fecha_expiracion'])) ?>.</p>
            <?php endif; ?>
        </article>
    </div>
</section>
