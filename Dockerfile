FROM php:8.3-apache

# Database drivers: mysqli (used by config.php) and PDO MySQL (used by the pages)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Render tells the container which port to listen on through $PORT
ENV PORT=10000
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf

# Silence Apache's "could not determine the server's name" warning
RUN echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf \
 && a2enconf servername

# Copy the project into the web folder
COPY . /var/www/html/