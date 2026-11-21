<?php
/** @var string $content */
$nombre = site('nombre_escuela', 'Escuela Primaria');
$pageTitle = !empty($titulo) ? $titulo . ' · ' . $nombre : $nombre;
$logo = logo_url();
$direccion = trim(site('direccion') . ', ' . site('colonia'), ', ');
$ciudad = trim(site('localidad') . ', ' . site('estado') . ' ' . site('cp'), ', ');
?><!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f2a5c">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e(site('lema', 'Sitio institucional de ' . $nombre)) ?>">
    <?php if ($logo): ?><link rel="icon" href="<?= e($logo) ?>"><?php endif; ?>
    <link rel="preload" href="<?= e(asset('fonts/nunito-latin-wght-normal.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/public.css')) ?>">
</head>
<body class="public">
<a class="skip-link" href="#contenido">Saltar al contenido</a>

<header class="site-header" id="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('/')) ?>">
            <?php if ($logo): ?><img src="<?= e($logo) ?>" alt="Logotipo de la escuela" class="brand-logo"><?php else: ?><span class="brand-logo brand-fallback"><?= icon('school') ?></span><?php endif; ?>
            <span class="brand-text">
                <strong><?= e($nombre) ?></strong>
                <?php if (site('localidad')): ?><small><?= e(site('localidad')) ?>, <?= e(site('estado')) ?></small><?php endif; ?>
            </span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-principal" data-toggle="#menu-principal">
            <span class="sr-only">Abrir o cerrar el menú</span>
            <?= icon('menu', 'icon icon-open') ?><?= icon('close', 'icon icon-close') ?>
        </button>
        <nav id="menu-principal" class="main-nav" aria-label="Principal">
            <?php foreach (public_nav() as $path => $label): ?>
                <a href="<?= e(url($path)) ?>" class="<?= is_active($path, $path === '/') ? 'active' : '' ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>

<main id="contenido">
    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="footer-wave" aria-hidden="true"></div>
    <div class="container footer-grid">
        <div class="footer-about">
            <div class="footer-brand">
                <?php if ($logo): ?><img src="<?= e($logo) ?>" alt="" class="footer-logo"><?php endif; ?>
                <strong><?= e($nombre) ?></strong>
            </div>
            <?php if (site('lema')): ?><p class="footer-lema"><?= e(site('lema')) ?></p><?php endif; ?>
            <?php if (site('facebook')): ?>
                <a class="social" href="<?= e(site('facebook')) ?>" target="_blank" rel="noopener"><?= icon('facebook') ?><span>Síguenos en Facebook</span></a>
            <?php endif; ?>
        </div>
        <div>
            <h3>Contacto</h3>
            <ul class="footer-list">
                <?php if ($direccion || $ciudad): ?>
                    <li><?= icon('pin') ?><span><?= e($direccion) ?><br><?= e($ciudad) ?></span></li>
                <?php endif; ?>
                <?php if (site('telefono')): ?><li><?= icon('phone') ?><span><?= e(site('telefono')) ?></span></li><?php endif; ?>
                <?php if (site('correo')): ?><li><?= icon('mail') ?><span><a href="mailto:<?= e(site('correo')) ?>"><?= e(site('correo')) ?></a></span></li><?php endif; ?>
                <?php if (site('horario')): ?><li><?= icon('clock') ?><span><?= e(site('horario')) ?></span></li><?php endif; ?>
            </ul>
        </div>
        <div>
            <h3>Navegación</h3>
            <ul class="footer-links">
                <?php foreach (public_nav() as $path => $label): ?>
                    <li><a href="<?= e(url($path)) ?>"><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <span>© <?= date('Y') ?> <?= e($nombre) ?></span>
            <a href="<?= e(url('/admin')) ?>">Acceso administrativo</a>
        </div>
    </div>
</footer>
<script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
