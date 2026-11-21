<?php
partial('page_hero', ['titulo' => 'Nosotros', 'subtitulo' => site('nombre_escuela')]);
$pendiente = 'Contenido pendiente por completar desde Panel → Configuración → Página Nosotros.';
?>
<section class="section">
    <div class="container narrow">
        <article class="content-block prose" id="historia" data-reveal>
            <p class="kicker">Quiénes somos</p>
            <h2 class="section-title">Historia de la institución</h2>
            <?php if (site('historia')): ?>
                <?= paragraphs(site('historia')) ?>
            <?php else: ?>
                <?php partial('pendiente', ['texto' => $pendiente]); ?>
            <?php endif; ?>
        </article>
    </div>
</section>

<section class="section section-tint">
    <div class="container two-col mv-grid">
        <article class="mv-card mv-mision" id="mision" data-reveal>
            <span class="mv-ico"><?= icon('target') ?></span>
            <h2>Misión</h2>
            <?php if (site('mision')): ?><?= paragraphs(site('mision')) ?><?php else: ?><?php partial('pendiente', ['texto' => $pendiente]); ?><?php endif; ?>
        </article>
        <article class="mv-card mv-vision" id="vision" data-reveal>
            <span class="mv-ico"><?= icon('eye') ?></span>
            <h2>Visión</h2>
            <?php if (site('vision')): ?><?= paragraphs(site('vision')) ?><?php else: ?><?php partial('pendiente', ['texto' => $pendiente]); ?><?php endif; ?>
        </article>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-intro center" data-reveal>
            <p class="kicker">Lo que nos guía</p>
            <h2 class="section-title section-title-center" id="valores">Nuestros valores</h2>
        </div>
        <?php
        $valores = array_filter(array_map('trim', preg_split('/\R/', site('valores'))));
        if ($valores): ?>
            <ul class="values">
                <?php foreach (array_values($valores) as $i => $v): ?>
                    <li data-reveal class="v-<?= $i % 4 ?>"><span class="v-ico"><?= icon('heart') ?></span><?= e($v) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <?php partial('pendiente', ['texto' => 'Valores pendientes por completar desde Panel → Configuración → Página Nosotros.']); ?>
        <?php endif; ?>
    </div>
</section>
