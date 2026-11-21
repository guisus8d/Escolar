<?php /** @var array $grupos */ /** @var array $valores */ ?>
<form method="post" action="<?= e(url('/admin/configuracion')) ?>" class="form" novalidate>
    <?= csrf_field() ?>
    <?php foreach ($grupos as $grupo => $fields): ?>
        <fieldset class="card">
            <legend><?= e($grupo) ?></legend>
            <div class="form-grid">
                <?php foreach ($fields as $key => $f): [$label, $type, $rule] = $f; $help = $f[3] ?? ''; ?>
                    <?= form_field([
                        'name' => $key, 'label' => $label, 'value' => $valores[$key] ?? '',
                        'type' => $type === 'textarea' ? 'textarea' : 'text',
                        'rows' => 5, 'required' => str_contains($rule, 'required'), 'help' => $help,
                    ]) ?>
                <?php endforeach; ?>
            </div>
        </fieldset>
    <?php endforeach; ?>
    <?php partial('form_actions', ['cancelar' => '/admin', 'texto' => 'Guardar configuración']); ?>
</form>
