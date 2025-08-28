FROM php:8.2-apache

# PDO MySQL 有効化
RUN docker-php-ext-install pdo pdo_mysql

# Apache の DocumentRoot は /var/www/html のままでOK
# （必要なら mod_rewrite など有効化:） 
# RUN a2enmod rewrite
