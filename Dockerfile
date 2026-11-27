FROM php:8.2-apache-bookworm
RUN apt-get update && apt-get install -y --no-install-recommends libpng-dev libjpeg62-turbo-dev libfreetype6-dev libwebp-dev && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp && docker-php-ext-install -j$(nproc) pdo_mysql gd && rm -rf /var/lib/apt/lists/*
COPY . /var/www/html/
COPY infra/apache.conf /etc/apache2/conf-available/dulce.conf
COPY infra/php.ini /usr/local/etc/php/conf.d/dulce.ini
COPY infra/iniciar.sh /usr/local/bin/iniciar
COPY infra/admin.php /opt/admin.php
RUN a2enconf dulce && chmod +x /usr/local/bin/iniciar && mkdir -p /opt/fotos /sesiones /var/www/html/uploads/productos && cp -a /var/www/html/uploads/productos/. /opt/fotos/ && rm -f /var/www/html/instalar.php /var/www/html/comprobar.php && chown -R www-data:www-data /var/www/html/uploads /sesiones
ENTRYPOINT ["/usr/local/bin/iniciar"]
CMD ["apache2-foreground"]
