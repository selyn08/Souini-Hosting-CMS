# Use the official PHP 8.0 image with Apache
FROM php:8.0-apache

# Install the PDO MySQL extension
# docker-php-ext-install is a helper script provided by the base image
RUN docker-php-ext-install pdo_mysql

# Enable Apache's mod_rewrite for friendly URLs (good practice)
RUN a2enmod rewrite

# Copy the application source code to the web server's root
COPY . /var/www/html/

# Set the working directory
WORKDIR /var/www/html/

# The base image already exposes port 80 and starts Apache
