<?php
/** @var string $content */
$logo = logo_url();
?><!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= e($titulo ?? 'Error') ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body class="auth">
<main class="auth-card wide">
    <?php if ($logo): ?><img src="<?= e($logo) ?>" alt="" class="auth-logo"><?php endif; ?>
    <?= $content ?>
</main>
</body>
</html>
