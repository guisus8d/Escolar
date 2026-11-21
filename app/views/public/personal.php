<?php
/** @var array $grupos */
partial('page_hero', ['titulo' => 'Personal', 'subtitulo' => 'Equipo directivo, docente, administrativo y de intendencia']);
?>
<section class="section">
    <div class="container">
        <?php foreach (Cargo::CATEGORIAS as $cat => $label): ?>
            <?php if (!empty($grupos[$cat])): ?>
                <h2 class="section-title"><?= e($label) ?></h2>
                <div class="grid grid-3 group-space">
                    <?php foreach ($grupos[$cat] as $p): partial('person_card', ['p' => $p]); endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</section>
