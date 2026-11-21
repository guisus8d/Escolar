<?php
/** @var array $personal */ /** @var array $avisos */ /** @var int $eventos */ /** @var int $fotos */ /** @var array $recientes */
$stats = [
    ['Docentes',             $personal['docente']['total'],        $personal['docente']['activos'] . ' activos',        '/admin/personal'],
    ['Personal administrativo', $personal['administrativo']['total'], $personal['administrativo']['activos'] . ' activos', '/admin/personal'],
    ['Intendentes',          $personal['intendencia']['total'],    $personal['intendencia']['activos'] . ' activos',    '/admin/personal'],
    ['Avisos publicados',    $avisos['publicados'],                $avisos['borradores'] . ' en borrador',              '/admin/avisos'],
    ['Eventos próximos',     $eventos,                             'visibles en el sitio',                              '/admin/eventos'],
    ['Fotografías',          $fotos,                               'en la galería',                                     '/admin/galeria'],
];
?>
<div class="stats">
    <?php foreach ($stats as [$label, $n, $sub, $link]): ?>
        <a class="stat" href="<?= e(url($link)) ?>">
            <span class="stat-n"><?= (int) $n ?></span>
            <span class="stat-label"><?= e($label) ?></span>
            <small><?= e($sub) ?></small>
        </a>
    <?php endforeach; ?>
</div>

<div class="two-col-admin">
    <section class="card">
        <h2>Accesos rápidos</h2>
        <div class="quick-actions">
            <a class="btn btn-primary" href="<?= e(url('/admin/avisos/crear')) ?>">Nuevo aviso</a>
            <a class="btn btn-outline" href="<?= e(url('/admin/eventos/crear')) ?>">Nuevo evento</a>
            <a class="btn btn-outline" href="<?= e(url('/admin/personal/crear')) ?>">Registrar personal</a>
            <a class="btn btn-outline" href="<?= e(url('/admin/galeria')) ?>">Subir fotografías</a>
            <?php if (Auth::isAdmin()): ?>
                <a class="btn btn-outline" href="<?= e(url('/admin/configuracion')) ?>">Configuración</a>
            <?php endif; ?>
        </div>
    </section>

    <section class="card">
        <h2>Avisos recientes</h2>
        <?php if ($recientes): ?>
            <ul class="plain-list">
                <?php foreach ($recientes as $a): ?>
                    <li>
                        <a href="<?= e(url('/admin/avisos/' . (int) $a['id'] . '/editar')) ?>"><?= e($a['titulo']) ?></a>
                        <?php partial('estado', ['on' => (bool) $a['publicado'], 'si' => 'Publicado', 'no' => 'Borrador']); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="muted">Todavía no hay avisos. Crea el primero desde «Nuevo aviso».</p>
        <?php endif; ?>
    </section>
</div>
