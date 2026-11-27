#!/bin/sh
set -eu
mkdir -p /sesiones /var/www/html/uploads/productos
if [ ! -f /var/www/html/uploads/productos/.inicializado ]; then
    cp -an /opt/fotos/. /var/www/html/uploads/productos/
    touch /var/www/html/uploads/productos/.inicializado
fi
chown -R www-data:www-data /sesiones /var/www/html/uploads/productos
chmod 700 /sesiones
exec docker-php-entrypoint "$@"
