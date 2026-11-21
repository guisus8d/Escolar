<?php
/** @var array $categorias */ /** @var array|null $actual */ /** @var array $avisos */ /** @var array $eventos */
partial('page_hero', ['titulo' => 'Avisos', 'subtitulo' => 'Comunicados, noticias y fechas importantes']);
?>
<section class="section">
    <div class="container two-col two-col-wide">
        <div>
            <nav class="filters" aria-label="Filtrar por categoría">
                <a href="<?= e(url('/avisos')) ?>" class="<?= $actual ? '' : 'active' ?>">Todos</a>
                <?php foreach ($categorias as $c): ?>
                    <a href="<?= e(url('/avisos?cat=' . $c['slug'])) ?>" class="<?= $actual && (int) $actual["id"] === (int) $c["id"] ? 'active' : '' ?>"><?= e($c['nombre']) ?></a>
                <?php endforeach; ?>
            </nav>
            <?php if ($avisos): ?>
                <div class="stack">
                    <?php foreach ($avisos as $a): partial('aviso_card', ['a' => $a]); endforeach; ?>
                </div>
            <?php else: ?>
                <?php partial('pendiente', ['texto' => 'No hay avisos publicados en esta categoría por el momento.']); ?>
            <?php endif; ?>
        </div>
        <aside>
            <h2 class="section-title">Eventos y fechas importantes</h2>
            <?php if ($eventos): ?>
                <ul class="events"><?php foreach ($eventos as $ev): partial('evento_item', ['ev' => $ev]); endforeach; ?></ul>
            <?php else: ?>
                <?php partial('pendiente', ['texto' => 'No hay eventos próximos registrados.']); ?>
            <?php endif; ?>
        </aside>
    </div>
</section>
