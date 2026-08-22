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

# Set ServerName untuk mencegah warning
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Default PORT environment variable (Render akan mengisinya otomatis, misal: 10000)
ENV PORT=80

# Konfigurasi Apache agar native membaca ${PORT} dari Render
RUN echo "Listen \${PORT}" > /etc/apache2/ports.conf
RUN echo '<VirtualHost *:${PORT}>\n\
    DocumentRoot /var/www/html\n\
    <Directory /var/www/html>\n\
        Options -Indexes +FollowSymLinks\n\
        AllowOverride All\n\
        Require all granted\n\
    </Directory>\n\
    ErrorLog ${APACHE_LOG_DIR}/error.log\n\
    CustomLog ${APACHE_LOG_DIR}/access.log combined\n\
</VirtualHost>' > /etc/apache2/sites-available/000-default.conf

# Set direktori kerja
WORKDIR /var/www/html

# Salin source code project ke container
COPY . /var/www/html/

# Hapus index.html di root agar index.php menjadi prioritas utama
RUN rm -f /var/www/html/index.html

# Atur permission file untuk Apache
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80 10000

CMD ["apache2-foreground"]
