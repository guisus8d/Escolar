<?php /** @var string $cancelar */ /** @var string|null $texto */ ?>
<div class="form-actions">
    <button class="btn btn-primary" type="submit"><?= e($texto ?? 'Guardar') ?></button>
    <a class="btn btn-outline" href="<?= e(url($cancelar)) ?>">Cancelar</a>
</div>
