# Imatge base a partir de la qual crearem la nostra
FROM php:8.4-apache 
# Directori per defecte de treball
WORKDIR /var/www/html
# Copia la carpeta app dins "." de contenidor, a on "." és el WORKDIR
COPY app .
# Exposa el port 80 del contenidor  
EXPOSE 80

# Incorporació del framework de tests de funcionament PHPUnit versió 12

# Actualiza repos y paquetes necesarios
RUN apt-get -y update && \
    apt-get -y install zip unzip curl

# Instala Composer en /usr/local/bin/composer
RUN curl -sS https://getcomposer.org/installer | php -- \
    --install-dir=/usr/local/bin \
    --filename=composer

# Instala PHPUnit 12 como dependencia de desarrollo
RUN composer require --dev phpunit/phpunit:^12
