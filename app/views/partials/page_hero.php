<?php /** @var string $titulo */ /** @var string|null $subtitulo */ ?>
<section class="page-hero">
    <div class="hero-bg" aria-hidden="true"><span></span><span></span></div>
    <div class="container page-hero-inner">
        <nav class="crumbs" aria-label="Ruta de navegación">
            <a href="<?= e(url('/')) ?>">Inicio</a><span aria-hidden="true">/</span><span aria-current="page"><?= e($titulo) ?></span>
        </nav>
        <h1><?= e($titulo) ?></h1>
        <?php if (!empty($subtitulo)): ?><p><?= e($subtitulo) ?></p><?php endif; ?>
    </div>
</section>
