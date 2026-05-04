# 1. Usar la imagen oficial de PHP con Apache
FROM php:8.2-apache

# 2. Instalar dependencias del sistema requeridas por Laravel
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    libzip-dev

# Limpiar caché de apt
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# 3. Instalar extensiones de PHP (vital para conexión a BD)
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# 4. Habilitar mod_rewrite de Apache (Para que funcionen las rutas de Laravel)
RUN a2enmod rewrite

# 5. Cambiar la raíz de Apache a la carpeta "public" de Laravel
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 6. Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 7. Copiar todos los archivos de tu proyecto al contenedor
WORKDIR /var/www/html
COPY . .

# 8. Instalar librerías de Laravel (vendor) e ignorar las de desarrollo
RUN composer install --no-dev --optimize-autoloader

# 9. Dar permisos a las carpetas que Laravel necesita modificar
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache