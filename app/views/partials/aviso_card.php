<?php /** @var array $a */ ?>
<article class="card aviso-card" data-reveal data-cat="<?= e($a['categoria_slug'] ?? '') ?>">
    <div class="meta">
        <span class="tag"><?= e($a['categoria']) ?></span>
        <time datetime="<?= e($a['fecha_publicacion']) ?>"><?= icon('calendar') ?><?= e(fecha_es($a['fecha_publicacion'])) ?></time>
    </div>
    <h3><a href="<?= e(url('/avisos/' . $a['slug'])) ?>"><?= e($a['titulo']) ?></a></h3>
    <p><?= e($a['resumen'] ?: excerpt($a['contenido'], 160)) ?></p>
    <a class="more" href="<?= e(url('/avisos/' . $a['slug'])) ?>">Leer más <?= icon('arrow') ?></a>
</article>
