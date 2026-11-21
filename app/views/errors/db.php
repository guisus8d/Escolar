<?php /** @var string $motivo */ /** @var string|null $detalle */ /** @var string $dbName */ ?>
<h1>Base de datos no configurada</h1>
<?php if ($motivo === 'esquema'): ?>
    <p>Se pudo conectar al servidor, pero faltan las tablas del sistema. Impórtalas con:</p>
    <pre class="code">mysql -u root -p &lt; database/schema.sql</pre>
<?php else: ?>
    <p>El sitio no pudo conectarse a MySQL/MariaDB. Sigue estos pasos desde la carpeta del proyecto:</p>
    <ol class="steps">
        <li><strong>Crea la base de datos y las tablas:</strong>
            <pre class="code">sudo mysql &lt; database/schema.sql</pre>
        </li>
        <li><strong>Crea un usuario para el sitio</strong> (cambia la contraseña):
            <pre class="code">sudo mysql -e "CREATE USER 'escuela_user'@'localhost' IDENTIFIED BY 'TU_CONTRASEÑA_SEGURA'; GRANT ALL ON <?= e($dbName) ?>.* TO 'escuela_user'@'localhost'; FLUSH PRIVILEGES;"</pre>
        </li>
        <li><strong>Configura la conexión:</strong>
            <pre class="code">cp .env.example .env
nano .env   # DB_NAME, DB_USER y DB_PASS</pre>
        </li>
        <li><strong>Crea el primer administrador:</strong>
            <pre class="code">php bin/crear-admin.php</pre>
        </li>
    </ol>
<?php endif; ?>
<p>Después recarga esta página.</p>
<?php if (!empty($detalle)): ?>
    <details><summary>Detalle técnico</summary><pre class="code"><?= e($detalle) ?></pre></details>
<?php endif; ?>
