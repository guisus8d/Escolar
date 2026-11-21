<?php
/** @var string $content */
$user = Auth::user();
$logo = logo_url();
?><!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e(($titulo ?? 'Panel') . ' · Panel administrativo') ?></title>
    <?php if ($logo): ?><link rel="icon" href="<?= e($logo) ?>"><?php endif; ?>
    <link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="admin">
<div class="admin-shell">
    <aside class="sidebar" id="sidebar" aria-label="Menú del panel">
        <a class="sidebar-brand" href="<?= e(url('/admin')) ?>">
            <?php if ($logo): ?><img src="<?= e($logo) ?>" alt="" class="sidebar-logo"><?php endif; ?>
            <span>Panel<br>administrativo</span>
        </a>
        <nav>
            <?php foreach (admin_nav() as $path => [$label]): ?>
                <a href="<?= e(url($path)) ?>" class="<?= is_active($path, $path === '/admin') ? 'active' : '' ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-foot">
            <a href="<?= e(url('/')) ?>" target="_blank" rel="noopener">Ver sitio público ↗</a>
        </div>
    </aside>

    <div class="admin-main">
        <header class="topbar">
            <button class="icon-btn menu-btn" type="button" data-toggle="#sidebar" aria-label="Abrir menú">☰</button>
            <h1 class="topbar-title"><?= e($titulo ?? '') ?></h1>
            <div class="topbar-user">
                <a href="<?= e(url('/admin/cuenta')) ?>" class="user-chip" title="Cambiar mi contraseña">
                    <span><?= e($user['nombre'] ?? '') ?></span><small><?= e(ucfirst($user['rol'] ?? '')) ?></small>
                </a>
                <form method="post" action="<?= e(url('/admin/logout')) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline btn-sm" type="submit">Cerrar sesión</button>
                </form>
            </div>
        </header>
        <main class="admin-content">
            <?php partial('flash'); ?>
            <?= $content ?>
        </main>
    </div>
</div>
<script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
