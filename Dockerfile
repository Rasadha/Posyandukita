FROM php:8.2-apache

# Install dependencies dan ekstensi database (PDO MySQL & PDO PostgreSQL)
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Aktifkan modul Apache rewrite dan headers
RUN a2enmod rewrite headers

# Izinkan .htaccess di folder web root
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Set direktori kerja
WORKDIR /var/www/html

# Salin source code project ke container
COPY . /var/www/html/

# Atur permission file untuk Apache
RUN chown -R www-data:www-data /var/www/html

# Salin dan siapkan entrypoint script untuk dynamic port Render ($PORT)
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80

ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]
