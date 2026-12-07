FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .

RUN composer install --no-interaction --prefer-dist --optimize-autoloader

RUN if [ ! -f .env ]; then echo "APP_KEY=" > .env; fi

RUN chmod -R 775 storage bootstrap/cache

EXPOSE 8000

CMD sh -c 'printf "APP_NAME=Laravel\nAPP_ENV=%s\nAPP_KEY=%s\nAPP_DEBUG=%s\nSESSION_DRIVER=%s\nCACHE_STORE=file\nDB_CONNECTION=%s\nDB_HOST=%s\nDB_PORT=%s\nDB_DATABASE=%s\nDB_USERNAME=%s\nDB_PASSWORD=%s\n" "${APP_ENV:-local}" "$(grep -E "^APP_KEY=" .env | cut -d= -f2-)" "${APP_DEBUG:-true}" "${SESSION_DRIVER:-file}" "${DB_CONNECTION:-mysql}" "${DB_HOST:-db}" "${DB_PORT:-3306}" "${DB_DATABASE:-belajar_laravel}" "${DB_USERNAME:-edhokurniawan_245314094}" "${DB_PASSWORD:-pass_edhokurniawan_245314094}" > .env && php artisan serve --host=0.0.0.0 --port=8000'