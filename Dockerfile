FROM alpine:3.14

# Install packages and remove default server definition
RUN apk --no-cache add \
  curl \
  nginx \
  php8 \
  php8-ctype \
  php8-curl \
  php8-dom \
  php8-fpm \
  php8-gd \
  php8-intl \
  php8-json \
  php8-mbstring \
  php8-mysqli \
  php8-opcache \
  php8-openssl \
  php8-phar \
  php8-session \
  php8-xml \
  php8-xmlreader \
  php8-simplexml \
  php8-zlib \
  php8-redis \
  php8-xmlwriter \
  php8-tokenizer \
  php8-pdo \
  php8-pdo_mysql \
  php8-pecl-apcu \
  python3 \
  py3-pip \
  supervisor

# Create symlink so programs depending on `php` still function
RUN ln -s /usr/bin/php8 /usr/bin/php

# Add composer and secmgr
RUN curl -sS https://getcomposer.org/installer | php && \
    chmod +x composer.phar && \
    mv composer.phar /usr/local/bin/composer && \
    pip3 install secmgr

# Configure nginx
COPY container/nginx /etc/nginx/

# Configure PHP-FPM
COPY container/fpm-pool.conf /etc/php8/php-fpm.d/www.conf
COPY container/php.ini /etc/php8/conf.d/custom.ini

# Configure supervisord and entrypoint
COPY container/supervisord.conf /etc/supervisor/supervisord.conf
COPY container/supervisord.conf /etc/supervisord.conf
COPY container/entrypoint.sh /entrypoint.sh

# Add application
WORKDIR /app
ADD ./api /app/api
ADD ./admin /app/admin
ADD ./docs /app/docs
ADD ./src /app/src
ADD ./schema /app/schema
ADD ./game-data /app/game-data
ADD ./environment /app/environment
COPY ./composer.json /app

# Install dependencies
RUN composer install --prefer-dist --no-dev

# Expose the port nginx is reachable on
EXPOSE 80

# Let supervisord start nginx & php-fpm
ENTRYPOINT ["/entrypoint.sh"]
