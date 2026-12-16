FROM php:8.2-apache

COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html

# Render provides the PORT env variable; make Apache listen on it.
CMD ["sh", "-c", "sed -i \"s/80/${PORT:-80}/g\" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
