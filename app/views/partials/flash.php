<?php
foreach (['ok' => 'success', 'error' => 'danger'] as $key => $class) {
    $msg = Flash::get($key);
    if ($msg) {
        echo '<div class="alert alert-' . $class . '" role="' . ($key === 'error' ? 'alert' : 'status') . '">' . e($msg) . '</div>';
    }
}
$errors = Flash::get('errors', []);
if ($errors) {
    echo '<div class="alert alert-danger" role="alert"><strong>Revisa el formulario:</strong><ul>';
    foreach ($errors as $err) {
        echo '<li>' . e($err) . '</li>';
    }
    echo '</ul></div>';
}
