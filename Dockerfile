git status# Use PHP 8.2 with Apache
FROM php:8.2-apache

# Set working directory
WORKDIR /var/www/html

# Install required PHP extensions
RUN docker-php-ext-install mysqli

# Enable Apache rewrite module
RUN a2enmod rewrite

# Copy project files
COPY . /var/www/html/

# Fix Config/config folder case for Linux
RUN if [ -d "/var/www/html/Config" ] && [ ! -d "/var/www/html/config" ]; then \
    mv /var/www/html/Config /var/www/html/config; \
    fi

# Set permissions for uploaded files
RUN mkdir -p /var/www/html/Storage/notes \
    && chown -R www-data:www-data /var/www/html/Storage

# Expose Apache port
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]