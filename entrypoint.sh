#!/bin/bash
set -e

# Render menetapkan port dinamis melalui environment variable $PORT (biasanya 10000)
# Script ini secara otomatis mengonfigurasi Apache agar mendengarkan pada port tersebut
TARGET_PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${TARGET_PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:${TARGET_PORT}>/g" /etc/apache2/sites-available/000-default.conf

exec "$@"
