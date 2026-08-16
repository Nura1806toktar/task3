FROM php:8.0-apache
RUN a2enmod rewrite
COPY index.php /var/www/html/index.php
COPY .htaccess /var/www/html/.htaccess
EXPOSE 80