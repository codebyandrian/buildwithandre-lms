FROM php:8.4-cli

# Install ekstensi PHP & sistem yang dibutuhkan Laravel
RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libonig-dev libxml2-dev libcurl4-openssl-dev \
    && docker-php-ext-install pdo_mysql mbstring xml curl zip bcmath gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

# Install dependency PHP (tanpa dev & tanpa npm sama sekali)
RUN composer install --no-dev --optimize-autoloader --ignore-platform-reqs

# Beri izin folder storage & bootstrap/cache
RUN chmod -R 775 storage bootstrap/cache

RUN printf "upload_max_filesize=64M\npost_max_size=64M\nmemory_limit=256M\n" > /usr/local/etc/php/conf.d/uploads.ini

# Jalankan migrasi, buat symlink storage, dan nyalakan server Laravel
CMD sh -c "php artisan storage:link || true && php artisan migrate --force && echo '=== STARTING SERVER ===' && exec php -S 0.0.0.0:${PORT:-8080} -t public"