# Sistema web institucional — Escuela Primaria "Profesor Germán López Trujillo"

PHP 8 + MySQL/MariaDB, sin frameworks ni dependencias externas.

## Puesta en marcha (Debian)

```bash
sudo apt install php-cli php-mysql php-mbstring php-gd php-xml mariadb-server
cd ~/Escolar
sudo mysql < database/schema.sql                       # crea BD, tablas y datos iniciales
sudo mysql -e "CREATE USER 'escuela_user'@'localhost' IDENTIFIED BY 'TU_CONTRASEÑA'; GRANT ALL ON escuela_primaria.* TO 'escuela_user'@'localhost'; FLUSH PRIVILEGES;"
cp .env.example .env && nano .env                      # DB_USER y DB_PASS
php bin/crear-admin.php                                # primer administrador
bin/serve.sh                                           # http://localhost:8000
```

Sitio público: `http://localhost:8000` · Panel: `http://localhost:8000/admin`

## Estructura

```
app/config       configuración (lee .env)          routes/web.php   todas las rutas
app/core         router, vistas, auth, CSRF…       database/        schema.sql
app/controllers  PaginasController + admin/        public/          index.php y assets (css/js)
app/models       acceso a datos (PDO preparado)    img/logo         logo.jpg (tuyo, no se toca)
app/views        layouts, partials, páginas        img/galeria      fotos subidas desde el panel
```

## Notas
- Roles: **administrador** (todo) y **editor** (personal, avisos, eventos, galería).
- El segundo registro de intendencia está inactivo ("Por completar"): edítalo en Panel → Personal y actívalo.
- Las coordenadas del mapa son una referencia aproximada del municipio: ajústalas en Panel → Configuración → Mapa.
- Apache: apunta el DocumentRoot a `public/` y crea un alias `/img` hacia `img/` (solo `logo` y `galeria`).
