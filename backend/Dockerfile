FROM dunglas/frankenphp:1.13.4-php8.5-trixie AS base
RUN install-php-extensions pdo_pgsql redis zip intl pcntl bcmath gd
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html

FROM base AS source
ENV COMPOSER_ALLOW_SUPERUSER=1
COPY laravel/ ./
RUN mkdir -p bootstrap/cache database/factories resources/views storage/logs storage/app/private storage/framework/cache/data storage/framework/views storage/framework/sessions

FROM source AS test
RUN touch .env
RUN composer install --prefer-dist --no-interaction --no-progress

FROM source AS production
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --optimize-autoloader \
    && php artisan vendor:publish --tag=laravel-assets --force \
    && test -d public/vendor/moonshine \
    && rm -rf tests phpunit.xml /root/.composer/cache /root/.cache/composer \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf 'upload_max_filesize=6M\npost_max_size=32M\nexpose_php=Off\nopcache.validate_timestamps=0\n' > "$PHP_INI_DIR/conf.d/app.ini" \
    && chown -R www-data:www-data storage bootstrap/cache
COPY docker/app/Caddyfile /etc/frankenphp/Caddyfile
ENV APP_ENV=production APP_DEBUG=false HOME=/tmp
USER www-data
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile", "--adapter", "caddyfile"]
