FROM php:8.2-apache

# Dépendances système, GD WebP/JPEG/PNG, SQLite et Node.js 20
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libwebp-dev \
    libsqlite3-dev \
    zip \
    unzip \
    git \
    curl \
    && curl -sL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

# Extensions PHP requises par Laravel + PDF (GD avec WebP/JPEG/PNG, Fileinfo, SQLite, MySQL, OPcache)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install gd pdo pdo_mysql pdo_sqlite opcache

# Limites d'upload alignées avec la validation Laravel (5 Mo)
RUN printf "upload_max_filesize=10M\npost_max_size=12M\nmemory_limit=256M\n" > /usr/local/etc/php/conf.d/genderlab.ini

# Activer mod_rewrite pour Laravel
RUN a2enmod rewrite

# Installer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Installer dépendances PHP & compiler les assets Vite pendant le build Docker
RUN composer install --no-dev --optimize-autoloader \
    && cp .env.example .env \
    && php artisan key:generate \
    && npm ci --no-audit --no-fund \
    && npm run build \
    && rm -rf node_modules

# Initialiser la base SQLite et les dossiers de stockage
RUN mkdir -p database storage/app/public/gels storage/app/public/pre_scans storage/app/public/qr_cache \
    storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    && touch database/database.sqlite \
    && chmod 664 database/database.sqlite \
    && chown -R www-data:www-data storage bootstrap/cache database

# Configurer Apache sur public/ et le port dynamique Render ($PORT)
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/000-default.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf

RUN printf "<Directory ${APACHE_DOCUMENT_ROOT}>\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>\n" > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel

EXPOSE 10000
CMD sh -c 'PORT=${PORT:-10000}; if [ -n "$RENDER_EXTERNAL_URL" ]; then export APP_URL="${APP_URL:-$RENDER_EXTERNAL_URL}"; export ASSET_URL="${ASSET_URL:-$APP_URL}"; fi; sed -ri "s/Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf && sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf && rm -rf public/storage && php artisan storage:link && php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan migrate --force && php artisan db:seed --force && chown -R www-data:www-data storage bootstrap/cache database && apache2-foreground'
