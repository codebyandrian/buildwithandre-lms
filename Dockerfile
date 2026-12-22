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

# Jalankan migrasi, seeder awal, dan server Laravel
CMD sh -c "php artisan migrate --force && php artisan db:seed --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}"