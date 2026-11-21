<?php
/** @var array $fotos */
partial('page_hero', ['titulo' => 'Instalaciones', 'subtitulo' => 'Conoce los espacios de nuestra escuela']);
?>
<section class="section">
    <div class="container">
        <?php if ($fotos): ?>
            <div class="gallery">
                <?php foreach ($fotos as $f): $src = img_url('galeria/' . $f['archivo']); $alt = $f['titulo'] ?: 'Fotografía de las instalaciones'; ?>
                    <figure data-reveal>
                        <a href="<?= e($src) ?>" data-lightbox="<?= e($f['titulo'] ?? '') ?>">
                            <img src="<?= e($src) ?>" alt="<?= e($alt) ?>" loading="lazy">
                        </a>
                        <?php if ($f['titulo'] || $f['descripcion']): ?>
                            <figcaption><strong><?= e($f['titulo']) ?></strong> <?= e($f['descripcion']) ?></figcaption>
                        <?php endif; ?>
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
