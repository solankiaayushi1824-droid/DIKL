FROM php:8.2-apache
RUN docker-php-ext-install pdo_mysql && a2enmod rewrite
COPY docker/apache-uploads.conf /etc/apache2/conf-available/dikl-uploads.conf
RUN a2enconf dikl-uploads
WORKDIR /var/www/html
