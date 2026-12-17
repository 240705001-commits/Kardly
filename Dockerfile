# 1) Library PHP
FROM composer:2 AS vendor
WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-reqs

# 2) Build CSS/JS
FROM node:22 AS assets
WORKDIR /app
COPY --from=vendor /app .
RUN npm install --ignore-scripts && npm run build

# 3) Server
FROM php:8.4-apache
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo_pgsql && a2enmod rewrite
WORKDIR /var/www/html
COPY --from=vendor /app .
COPY --from=assets /app/public/build public/build
# Agar HTTPS terbaca benar di belakang proxy Render
RUN sed -i 's/->withMiddleware(function (Middleware $middleware): void {/&\n        $middleware->trustProxies(at: "*");/' bootstrap/app.php
RUN printf '<VirtualHost *:*>\n DocumentRoot /var/www/html/public\n <Directory /var/www/html/public>\n  AllowOverride All\n  Require all granted\n  FallbackResource /index.php\n </Directory>\n</VirtualHost>\n' > /etc/apache2/sites-available/000-default.conf
RUN mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache
CMD sed -i "s/^Listen 80$/Listen ${PORT:-10000}/" /etc/apache2/ports.conf && php artisan storage:link --force && php artisan migrate --force && apache2-foreground
