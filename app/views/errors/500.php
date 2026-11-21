<?php /** @var string|null $detalle */ ?>
<h1>Ocurrió un error</h1>
<p>El servidor no pudo completar la solicitud. Intenta de nuevo en unos minutos.</p>
<?php if (!empty($detalle)): ?><pre class="code"><?= e($detalle) ?></pre><?php endif; ?>
<p><a class="btn btn-primary" href="<?= e(url('/')) ?>">Ir al inicio</a></p>
