# Dockerfile pour site PHP simple (Apache)
FROM php:8.2-apache

# Copie le code dans le dossier web d'Apache
COPY . /var/www/html

# Active mod_rewrite si besoin (utile pour frameworks PHP)
RUN a2enmod rewrite

# Installe extensions courantes (MySQL, PDO, etc.)
RUN docker-php-ext-install pdo pdo_mysql

# Configure Apache pour écouter sur le port attendu par Render (10000)
ENV PORT 10000
RUN sed -ri 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
 && sed -ri 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf

EXPOSE 10000

# Lancer Apache au démarrage du container
CMD ["apache2-foreground"]
