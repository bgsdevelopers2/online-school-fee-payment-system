FROM php:8.2-apache

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Set working directory to Apache document root
WORKDIR /var/www/html

# Copy application files
COPY Online_School_Fees_Payment_System_Project/ /var/www/html/

# Set permissions for Apache
RUN chown -R www-data:www-data /var/www/html

# Expose default Render port
EXPOSE 10000

# Configure Apache to listen on Render's $PORT (defaults to 10000) and start Apache
CMD ["sh", "-c", "PORT=${PORT:-10000}; sed -i \"s/Listen 80/Listen ${PORT}/g\" /etc/apache2/ports.conf && sed -i \"s/:80/:${PORT}/g\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
