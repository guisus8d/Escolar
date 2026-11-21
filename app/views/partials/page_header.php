<?php /** @var string $texto */ /** @var string|null $boton */ /** @var string|null $enlace */ ?>
<div class="page-header">
    <p class="lead"><?= e($texto ?? '') ?></p>
    <?php if (!empty($boton)): ?><a class="btn btn-primary" href="<?= e(url($enlace)) ?>"><?= e($boton) ?></a><?php endif; ?>
</div>
