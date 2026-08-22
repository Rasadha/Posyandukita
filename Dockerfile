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

# Set ServerName untuk mencegah warning Apache
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Set direktori kerja
WORKDIR /var/www/html

# Salin source code project ke container
COPY . /var/www/html/

# Hapus index.html di root agar index.php selalu menjadi prioritas utama
RUN rm -f /var/www/html/index.html

# Atur permission file untuk Apache
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

# Jalankan Apache dengan dynamic port Render ($PORT) langsung tanpa file .sh eksternal
CMD sh -c "sed -i \"s/80/\${PORT:-80}/g\" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"
