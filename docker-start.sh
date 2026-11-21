#!/bin/sh
# Apache solo puede tener un MPM: dejamos únicamente prefork (el que usa mod_php)
rm -f /etc/apache2/mods-enabled/mpm_*.load /etc/apache2/mods-enabled/mpm_*.conf
ln -sf /etc/apache2/mods-available/mpm_prefork.load /etc/apache2/mods-enabled/mpm_prefork.load
ln -sf /etc/apache2/mods-available/mpm_prefork.conf /etc/apache2/mods-enabled/mpm_prefork.conf

# Railway indica el puerto en la variable PORT
PORT="${PORT:-80}"
sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# El volumen montado en img/galeria llega con dueño root: se lo damos a Apache
mkdir -p /var/www/html/img/galeria
chown -R www-data:www-data /var/www/html/img
exec apache2-foreground
