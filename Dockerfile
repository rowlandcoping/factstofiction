FROM php:8.3-apache

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Enable mysqli extension (you'll need this too)
RUN docker-php-ext-install mysqli

# Copy custom PHP config
COPY php.ini /usr/local/etc/php/

# NB in dev the image is overridden by the volume mount
# to keep dev behaviour no need for any other changes.
COPY . .