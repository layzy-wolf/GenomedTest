FROM php:8.4-fpm-alpine

WORKDIR /app

ENV COMPOSER_ALLOW_SUPERUSER=1 \
    COMPOSER_HOME=/tmp/composer

RUN set -eux; \
    apk add --no-cache \
      bash \
      git \
      icu-dev \
      imagemagick \
      libjpeg-turbo-dev \
      libpng-dev \
      libwebp-dev \
      freetype-dev \
      oniguruma-dev \
      unzip \
      zip \
      libzip-dev \
      gd \
    ; \
    docker-php-ext-install -j"$(nproc)" \
      bcmath \
      exif \
      mbstring \
      gd \
      opcache \
      pdo_mysql \
    ; \
    apk add --no-cache --virtual .phpize-deps $PHPIZE_DEPS imagemagick-dev; \
    pecl install imagick; \
    docker-php-ext-enable imagick; \
    apk del --no-cache \
      .phpize-deps \
      icu-dev \
      libjpeg-turbo-dev \
      libpng-dev \
      libwebp-dev \
      freetype-dev \
      oniguruma-dev \
      libzip-dev \
      imagemagick-dev \
    ; \
    rm -rf /tmp/* /var/cache/apk/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

COPY ./docker/php/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

EXPOSE 9000

ENTRYPOINT ["entrypoint"]
CMD ["php-fpm", "-F"]
