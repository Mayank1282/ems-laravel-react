# Pure PHP API image — PHP 8.4 (patched for PHP2Shell: CVE-2026-109618/109619)
FROM php:8.4.27-cli

# System deps + PHP extensions Laravel needs.
RUN apt-get update && apt-get install -y \
        git unzip libzip-dev libonig-dev \
    && docker-php-ext-install pdo_mysql mbstring zip bcmath \
    && rm -rf /var/lib/apt/lists/*

# PHP2Shell extra hardening + hide PHP version in headers
RUN echo "session.upload_progress.enabled = Off" > /usr/local/etc/php/conf.d/zz-security.ini \
 && echo "expose_php = Off" >> /usr/local/etc/php/conf.d/zz-security.ini

# Print PHP version in build logs (verification)
RUN php -v

# Composer.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist \
    && php artisan storage:link || true

# Render provides $PORT.
CMD php artisan migrate --force && php artisan db:seed --force && php artisan serve --host 0.0.0.0 --port ${PORT:-8000}
