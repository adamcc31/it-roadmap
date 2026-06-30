FROM php:8.4-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libicu-dev \
    libpq-dev \
    zip \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions (including OPcache)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql pgsql gd mbstring exif pcntl bcmath zip intl sockets opcache

# Install Node.js 20
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# --- Fix 3: Install dependencies at build time (cached layers) ---
# Copy dependency manifests first for optimal layer caching
COPY composer.json composer.lock* ./
RUN composer install --no-interaction --optimize-autoloader --no-scripts

COPY package.json package-lock.json* ./
RUN npm ci

# Copy application source
COPY . .

# Build frontend assets (Vite production build)
RUN npm run build

# --- Fix 4: OPcache configuration for production ---
RUN echo 'opcache.enable=1\n\
opcache.memory_consumption=256\n\
opcache.interned_strings_buffer=16\n\
opcache.max_accelerated_files=10000\n\
opcache.validate_timestamps=0\n\
opcache.revalidate_freq=0\n\
opcache.save_comments=1\n\
opcache.jit_buffer_size=256M\n\
opcache.jit=1255\n\
opcache.max_wasted_percentage=10' > /usr/local/etc/php/conf.d/opcache.ini

# Ensure storage and cache directories exist and are writable
RUN mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

# Copy entrypoint
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 8000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]