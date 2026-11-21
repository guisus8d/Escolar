#!/bin/sh
# Railway indica el puerto en la variable PORT
PORT="${PORT:-80}"
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
# El volumen montado en img/galeria llega con dueño root: se lo damos a Apache
mkdir -p /var/www/html/img/galeria
chown -R www-data:www-data /var/www/html/img
exec apache2-foreground
