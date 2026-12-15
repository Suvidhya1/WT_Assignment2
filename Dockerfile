FROM php:8.4-apache

WORKDIR /var/www/html

COPY index.html .
COPY style.css .
COPY script.js .
COPY register.php .

EXPOSE 80

CMD ["apache2-foreground"]