FROM php:8.4-cli

# Systempakete und PHP-Erweiterungen, die Laravel braucht
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libzip-dev libicu-dev \
    && docker-php-ext-install pdo_mysql zip intl bcmath opcache \
    && rm -rf /var/lib/apt/lists/*

# OPcache: macht die App im Container deutlich schneller, weil PHP-Dateien
# nicht bei jedem Aufruf neu vom (langsamen) Windows-Laufwerk gelesen werden.
# Änderungen am Code werden spätestens nach 2 Sekunden erkannt.
RUN { \
      echo 'opcache.enable=1'; \
      echo 'opcache.enable_cli=1'; \
      echo 'opcache.memory_consumption=256'; \
      echo 'opcache.max_accelerated_files=20000'; \
      echo 'opcache.validate_timestamps=1'; \
      echo 'opcache.revalidate_freq=2'; \
      echo 'realpath_cache_size=4096K'; \
      echo 'realpath_cache_ttl=600'; \
    } > /usr/local/etc/php/conf.d/opcache-dev.ini

# Composer aus dem offiziellen Image übernehmen
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

EXPOSE 8000

# PHP-Server direkt starten (statt "artisan serve"), damit Umgebungsvariablen
# aus compose.yaml wie DB_HOST bei der App ankommen
CMD ["sh", "-c", "cd public && exec php -S 0.0.0.0:8000 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php"]
