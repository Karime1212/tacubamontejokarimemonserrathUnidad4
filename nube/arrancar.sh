#!/bin/sh
set -eu
. /etc/apache2/envvars
mkdir -p "$APACHE_RUN_DIR" "$APACHE_LOCK_DIR" "$APACHE_LOG_DIR" /sesiones /tmp/appa /tmp/appb
chown www-data:www-data /sesiones /tmp/appa /tmp/appb
chmod 700 /sesiones
php /opt/iniciar.php
exec /usr/bin/supervisord -c /opt/supervisor.conf
