<?php
/** @var array $fotos */
partial('page_hero', ['titulo' => 'Instalaciones', 'subtitulo' => 'Conoce los espacios de nuestra escuela']);
?>
<section class="section">
    <div class="container">
        <?php if ($fotos): ?>
            <p class="gallery-count" data-reveal><?= icon('image') ?> <?= count($fotos) ?> fotografía<?= count($fotos) === 1 ? '' : 's' ?> · toca una imagen para verla en grande</p>
            <div class="gallery" data-gallery>
                <?php foreach ($fotos as $i => $f): $src = img_url('galeria/' . $f['archivo']); $alt = $f['titulo'] ?: 'Fotografía de las instalaciones'; ?>
                    <figure data-reveal>
                        <a href="<?= e($src) ?>" data-caption="<?= e(trim(($f['titulo'] ?? '') . ' — ' . ($f['descripcion'] ?? ''), ' —')) ?>" aria-label="Ampliar: <?= e($alt) ?>">
                            <img src="<?= e($src) ?>" alt="<?= e($alt) ?>" loading="lazy">
                            <span class="g-zoom" aria-hidden="true"><?= icon('zoom') ?></span>
                            <?php if ($f['titulo']): ?><span class="g-title"><?= e($f['titulo']) ?></span><?php endif; ?>
                        </a>
                    </figure>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="gallery gallery-empty" aria-label="Espacios reservados para fotografías">
                <?php for ($i = 0; $i < 6; $i++): ?><div class="photo-placeholder"><?= icon('image', 'icon icon-xl') ?><span>Fotografía pendiente</span></div><?php endfor; ?>
            </div>
            <p class="muted center">Las fotografías de las instalaciones se agregan desde Panel → Galería.</p>
        <?php endif; ?>
    </div>
</section>
