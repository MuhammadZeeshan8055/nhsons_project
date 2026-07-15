FROM webdevops/php-apache:7.4

ENV WEB_DOCUMENT_ROOT=/app/public
ENV WEB_DOCUMENT_INDEX=index.php
ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /app

# Composer (usually already present on this image; ensure it exists)
RUN if ! command -v composer >/dev/null 2>&1; then \
      curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer; \
    fi

COPY docker/entrypoint.sh /entrypoint.d/99-laravel.sh
RUN chmod +x /entrypoint.d/99-laravel.sh \
    && sed -i 's/\r$//' /entrypoint.d/99-laravel.sh

COPY . /app

RUN if [ -f .env.docker ]; then cp .env.docker .env; fi \
    && composer install --no-interaction --prefer-dist --optimize-autoloader \
    && chown -R application:application /app/storage /app/bootstrap/cache \
    && chmod -R 775 /app/storage /app/bootstrap/cache

EXPOSE 80
