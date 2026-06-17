# Usa una versión oficial de PHP con Apache
FROM php:8.2-apache

# Habilita el módulo de reescritura de Apache
RUN a2enmod rewrite

# Copia todo el contenido al directorio de Apache
COPY . /var/www/html/

# Asegura los permisos correctos
RUN chown -R www-data:www-data /var/www/html

# Expone el puerto 80
EXPOSE 80
