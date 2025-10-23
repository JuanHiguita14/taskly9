# ----------------------------------------------------
# 1. IMAGEN BASE
# Usa la imagen base oficial de PHP con Alpine (muy ligera) y PHP-FPM
# ----------------------------------------------------
FROM php:8.2-fpm-alpine

# ----------------------------------------------------
# 2. DEPENDENCIAS DEL SISTEMA
# Instala dependencias del sistema necesarias para Laravel y PHP
# Agregamos 'libzip-dev' para la extensión zip de PHP
# ----------------------------------------------------
RUN apk update && apk add --no-cache \
    git \
    curl \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip

# ----------------------------------------------------
# 3. EXTENSIONES DE PHP
# Instala extensiones PHP necesarias para Laravel
# Agregamos 'zip'
# ----------------------------------------------------
RUN docker-php-ext-install pdo_mysql opcache bcmath zip

# ----------------------------------------------------
# 4. CONFIGURACIÓN DEL ENTORNO
# ----------------------------------------------------
# Establece el directorio de trabajo
WORKDIR /var/www

# Instala Composer globalmente
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# ** [NUEVO ORDEN] **
# 1. Copia TODO el código AHORA. Esto incluye 'artisan' y el código fuente.
COPY . .


# Copia solo los archivos de dependencias para aprovechar la caché de Docker
COPY composer.json composer.lock ./

# ** [CORRECCIÓN CLAVE PARA EL ERROR DE LARAVEL] **
# Crea la carpeta de caché que Composer necesita para el 'package:discover'
RUN mkdir -p bootstrap/cache

# Instala las dependencias de Laravel (sin las de desarrollo)
RUN composer install --no-dev --optimize-autoloader --ignore-platform-reqs

# ----------------------------------------------------
# 5. COPIA DE CÓDIGO Y PERMISOS
# ----------------------------------------------------
# Copia el resto de los archivos del proyecto (excluyendo lo del .dockerignore)
COPY . .

# Permisos para Laravel (storage y bootstrap/cache)
# Los permisos son necesarios para que el servidor web (www-data) pueda escribir logs y cache
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# ----------------------------------------------------
# 6. EXPOSICIÓN Y ARRANQUE
# ----------------------------------------------------
# Puerto por defecto de PHP-FPM
EXPOSE 9000

# El comando de inicio predeterminado
CMD ["php-fpm"]




