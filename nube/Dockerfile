FROM caddy:2.10 AS caddy
RUN mkdir /salida && cat /usr/bin/caddy > /salida/caddy && chmod 755 /salida/caddy
FROM php:8.2-apache-bookworm
RUN apt-get update && apt-get install -y --no-install-recommends ca-certificates supervisor libpng-dev libjpeg62-turbo-dev libfreetype6-dev libwebp-dev && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp && docker-php-ext-install -j$(nproc) pdo_mysql gd && rm -rf /var/lib/apt/lists/*
COPY --from=caddy /salida/caddy /usr/local/bin/caddy
COPY . /var/www/html/
COPY infra/apache.conf /etc/apache2/conf-available/dulce.conf
COPY infra/php.ini /usr/local/etc/php/conf.d/dulce.ini
COPY nube/limites.conf /etc/apache2/conf-available/limites.conf
COPY nube/appa.conf /opt/appa.conf
COPY nube/appb.conf /opt/appb.conf
COPY nube/supervisor.conf /opt/supervisor.conf
COPY nube/Caddyfile /opt/Caddyfile
COPY nube/iniciar.php /opt/iniciar.php
COPY nube/arrancar.sh /usr/local/bin/arrancar
RUN a2enconf dulce limites && a2dissite 000-default && truncate -s 0 /etc/apache2/ports.conf && chmod +x /usr/local/bin/arrancar && mkdir -p /sesiones /tmp/appa /tmp/appb /var/www/html/uploads/productos && rm -f /var/www/html/instalar.php /var/www/html/comprobar.php && chown -R www-data:www-data /sesiones /tmp/appa /tmp/appb /var/www/html/uploads && chmod 700 /sesiones
ENV PORT=10000 PROXY_IP=127.0.0.1 FOTOS_BD=1 PUBLIC_PROTOCOL=https
EXPOSE 10000
ENTRYPOINT ["/usr/local/bin/arrancar"]
