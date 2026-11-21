<?php
/** @var string $embed */ /** @var string $enlace */
partial('page_hero', ['titulo' => 'Ubicación', 'subtitulo' => 'Cómo llegar a la escuela']);
?>
<section class="section">
    <div class="container two-col two-col-map">
        <div data-reveal>
            <h2 class="section-title">Dirección</h2>
            <address class="address-card">
                <span class="address-ico"><?= icon('pin') ?></span>
                <div>
                    <strong><?= e(site('nombre_escuela')) ?></strong>
                    <?= e(site('direccion')) ?><br>
                    <?= e(trim(site('colonia'), ', ')) ?><br>
                    <?= e(site('localidad')) ?>, <?= e(site('estado')) ?>, <?= e(site('pais')) ?><br>
                    C.P. <?= e(site('cp')) ?>
                </div>
            </address>
            <?php if (site('mapa_referencia')): ?>
                <h3>Referencia</h3>
                <?= paragraphs(site('mapa_referencia')) ?>
            <?php else: ?>
                <?php partial('pendiente', ['texto' => 'Referencia geográfica pendiente (Panel → Configuración → Mapa).']); ?>
            <?php endif; ?>
            <p><a class="btn btn-primary" href="<?= e($enlace) ?>" target="_blank" rel="noopener">Abrir en OpenStreetMap <?= icon('arrow') ?></a></p>
        </div>
        <div data-reveal>
            <div class="map-frame">
                <iframe title="Mapa de ubicación de la escuela" src="<?= e($embed) ?>" loading="lazy" referrerpolicy="no-referrer"></iframe>
            </div>
            <p class="muted small">Mapa © colaboradores de OpenStreetMap. La posición del marcador es una referencia del municipio y puede ajustarse en el panel.</p>
        </div>
    </div>
</section>
