FROM dunglas/frankenphp:1.13.4-php8.5-trixie
RUN install-php-extensions pdo_pgsql redis zip intl pcntl bcmath gd
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
