#!/usr/bin/env bash
# Inicia el sitio en http://localhost:8000  (Ctrl+C para detener)
cd "$(dirname "$0")/.." || exit 1
[ -f .env ] || { echo "Falta .env: ejecuta  cp .env.example .env  y completa los datos de la base de datos."; }
exec php -S 127.0.0.1:8000 -t public router.php
