<?php
/** @var array $avisos */ /** @var array $eventos */ /** @var array $fotos */
$logo = logo_url();
$accesos = [
    '/nosotros'      => ['Nosotros', 'Historia, misión, visión y valores.', 'book', 'blue'],
    '/instalaciones' => ['Instalaciones', 'Conoce los espacios de la escuela.', 'image', 'sun'],
    '/ubicacion'     => ['Ubicación', 'Dirección y mapa para llegar.', 'pin', 'coral'],
    '/avisos'        => ['Avisos', 'Comunicados, noticias y fechas.', 'megaphone', 'leaf'],
];
// Datos rápidos: solo se muestran los que ya están capturados
$datos = array_filter([
    ['clock', 'Horario', site('horario')],
    ['sun', 'Turno', site('turno')],
    ['hash', 'Clave CCT', site('clave_cct')],
    ['phone', 'Teléfono', site('telefono')],
], fn ($d) => $d[2] !== '');
$direccion = trim(site('direccion') . ', ' . site('colonia') . ', ' . site('localidad') . ', ' . site('estado') . ' ' . site('cp'), ', ');
?>
<section class="hero">
    <div class="hero-bg" aria-hidden="true"><span></span><span></span><span></span></div>
    <div class="container hero-inner">
        <div class="hero-text">
            <p class="eyebrow"><?= icon('cap') ?> Bienvenidos</p>
            <h1><?= e(site('nombre_escuela')) ?></h1>
            <?php if (site('lema')): ?><p class="hero-lema"><?= e(site('lema')) ?></p><?php endif; ?>
            <div class="hero-copy">
                <?php if (site('texto_inicio')): ?>
                    <?= paragraphs(site('texto_inicio')) ?>
                <?php else: ?>
                    <?php partial('pendiente', ['texto' => 'Texto de presentación pendiente. Se edita en Panel → Configuración.']); ?>
                <?php endif; ?>
            </div>
            <div class="hero-actions">
                <a class="btn btn-sun" href="<?= e(url('/avisos')) ?>">Ver avisos <?= icon('arrow') ?></a>
                <a class="btn btn-light" href="<?= e(url('/nosotros')) ?>">Conoce la escuela</a>
            </div>
        </div>
        <div class="hero-art">
            <div class="hero-logo">
                <?php if ($logo): ?>
                    <img src="<?= e($logo) ?>" alt="Logotipo de <?= e(site('nombre_escuela')) ?>">
                <?php else: ?>
                    <?= icon('school', 'icon icon-xl') ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php if ($datos): ?>
<section class="info-band" aria-label="Datos de la escuela">
    <div class="container">
        <ul class="info-cards">
            <?php foreach ($datos as [$ico, $label, $valor]): ?>
                <li data-reveal>
                    <span class="info-ico"><?= icon($ico) ?></span>
                    <span><small><?= e($label) ?></small><strong><?= e($valor) ?></strong></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="section-intro" data-reveal>
            <p class="kicker">Explora el sitio</p>
            <h2 class="section-title">Todo lo que necesitas, en un solo lugar</h2>
        </div>
        <div class="grid grid-4">
            <?php foreach ($accesos as $path => [$label, $desc, $ico, $tone]): ?>
                <a class="quick-link tone-<?= e($tone) ?>" href="<?= e(url($path)) ?>" data-reveal>
                    <span class="quick-ico"><?= icon($ico) ?></span>
                    <strong><?= e($label) ?></strong>
                    <span class="quick-desc"><?= e($desc) ?></span>
                    <span class="quick-go"><?= icon('arrow') ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-tint">
    <div class="container two-col two-col-photos">
        <div data-reveal>
            <p class="kicker">Conócenos</p>
            <h2 class="section-title">Información general</h2>
            <ul class="contact-list">
                <li><?= icon('pin') ?><span><small>Dirección</small><?= e($direccion) ?></span></li>
                <li><?= icon('hash') ?><span><small>Clave CCT</small><?= site('clave_cct') ? e(site('clave_cct')) : '<em class="muted">Por completar</em>' ?></span></li>
                <li><?= icon('clock') ?><span><small>Horario</small><?= site('horario') ? e(site('horario')) : '<em class="muted">Por completar</em>' ?></span></li>
                <li><?= icon('phone') ?><span><small>Teléfono</small><?= site('telefono') ? e(site('telefono')) : '<em class="muted">Por completar</em>' ?></span></li>
                <li><?= icon('mail') ?><span><small>Correo</small><?= site('correo') ? '<a href="mailto:' . e(site('correo')) . '">' . e(site('correo')) . '</a>' : '<em class="muted">Por completar</em>' ?></span></li>
            </ul>
        </div>
        <div data-reveal>
            <p class="kicker">Nuestra escuela</p>
            <h2 class="section-title">Fotografías institucionales</h2>
            <?php if ($fotos): ?>
                <div class="photo-strip">
                    <?php foreach ($fotos as $f): ?>
                        <img src="<?= e(img_url('galeria/' . $f['archivo'])) ?>" alt="<?= e($f['titulo'] ?: 'Fotografía de la escuela') ?>" loading="lazy">
                    <?php endforeach; ?>
                </div>
                <p><a class="more" href="<?= e(url('/instalaciones')) ?>">Ver toda la galería <?= icon('arrow') ?></a></p>
            <?php else: ?>
                <div class="photo-placeholder">
                    <?= icon('image', 'icon icon-xl') ?>
                    <span>Espacio para fotografías institucionales</span>
                    <small>Se suben desde Panel → Galería.</small>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container two-col two-col-wide">
        <div>
            <div class="section-head" data-reveal>
                <div>
                    <p class="kicker">Mantente al día</p>
                    <h2 class="section-title">Últimos avisos</h2>
                </div>
                <a class="more" href="<?= e(url('/avisos')) ?>">Ver todos <?= icon('arrow') ?></a>
            </div>
            <?php if ($avisos): ?>
                <div class="stack">
                    <?php foreach ($avisos as $a): partial('aviso_card', ['a' => $a]); endforeach; ?>
                </div>
            <?php else: ?>
                <?php partial('pendiente', ['texto' => 'Aún no hay avisos publicados.']); ?>
            <?php endif; ?>
        </div>
        <aside>
            <div data-reveal>
                <p class="kicker">Calendario</p>
                <h2 class="section-title">Próximos eventos</h2>
            </div>
            <?php if ($eventos): ?>
                <ul class="events"><?php foreach ($eventos as $ev): partial('evento_item', ['ev' => $ev]); endforeach; ?></ul>
            <?php else: ?>
                <?php partial('pendiente', ['texto' => 'No hay eventos próximos registrados.']); ?>
            <?php endif; ?>
        </aside>
    </div>
</section>

<section class="cta">
    <div class="container cta-inner" data-reveal>
        <div>
            <h2>¿Quieres visitarnos?</h2>
            <p>Estamos en <?= e(site('localidad', 'tu comunidad')) ?>. Consulta el mapa y la referencia para llegar a la escuela.</p>
        </div>
        <a class="btn btn-sun" href="<?= e(url('/ubicacion')) ?>"><?= icon('pin') ?> Cómo llegar</a>
    </div>
</section>
