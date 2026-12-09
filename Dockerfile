# PHP 8.2 + Apache image for the Student Notes Sharing System
FROM php:8.2-apache

# The app talks to MySQL through mysqli
RUN docker-php-ext-install mysqli

# The app accepts PDFs up to 5 MB, but PHP's default upload limit is 2 MB
RUN { \
      echo "upload_max_filesize = 6M"; \
      echo "post_max_size = 8M"; \
    } > /usr/local/etc/php/conf.d/uploads.ini

WORKDIR /var/www/html
COPY . /var/www/html/

# Folder where uploaded PDFs are stored; Apache runs as www-data
RUN mkdir -p /var/www/html/storage/notes \
    && chown -R www-data:www-data /var/www/html/storage

EXPOSE 80
