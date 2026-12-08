# Dùng để deploy lên Render / Railway / Fly.io (PHP + Apache + SQLite)
FROM php:8.2-apache
RUN a2enmod rewrite \
 && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf
COPY . /var/www/html/
RUN mkdir -p /var/www/html/data /var/www/html/uploads/labs \
 && chown -R www-data:www-data /var/www/html/data /var/www/html/uploads
EXPOSE 80
