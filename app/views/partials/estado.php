<?php /** @var bool $on */ /** @var string|null $si */ /** @var string|null $no */ ?>
<span class="badge <?= $on ? 'badge-ok' : 'badge-off' ?>"><?= e($on ? ($si ?? 'Activo') : ($no ?? 'Inactivo')) ?></span>
