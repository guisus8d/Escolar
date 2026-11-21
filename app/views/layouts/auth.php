<?php
/** @var string $content */
$logo = logo_url();
?><!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e(($titulo ?? 'Acceso') . ' · Panel administrativo') ?></title>
    <?php if ($logo): ?><link rel="icon" href="<?= e($logo) ?>"><?php endif; ?>
    <link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="auth">
<main class="auth-card">
    <?php if ($logo): ?><img src="<?= e($logo) ?>" alt="Logotipo de la escuela" class="auth-logo"><?php endif; ?>
    <?php partial('flash'); ?>
    <?= $content ?>
    <p class="auth-back"><a href="<?= e(url('/')) ?>">← Volver al sitio público</a></p>
</main>
</body>
</html>
