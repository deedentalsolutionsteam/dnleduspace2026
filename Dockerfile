# =============================================================================
# UMP | Dental CAx Technology - Course Portal
# Dockerfile - PHP 8.x + Apache cho môi trường phát triển local
# =============================================================================

FROM php:8.2-apache

# Cài đặt các extension PHP cần thiết
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        soap \
        sockets \
    && a2enmod rewrite

# Cài đặt Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Thiết lập working directory
WORKDIR /var/www/html

# Copy mã nguồn vào container
COPY . .

# Cấp quyền cho thư mục logs và uploads
RUN chown -R www-data:www-data /var/www/html/logs \
    && chown -R www-data:www-data /var/www/html/uploads \
    && chmod -R 755 /var/www/html/logs \
    && chmod -R 777 /var/www/html/uploads

# Copy cấu hình Apache (nếu cần)
COPY .htaccess /var/www/html/.htaccess

# Expose port 80
EXPOSE 80

# Khởi động Apache
CMD ["apache2-foreground"]
