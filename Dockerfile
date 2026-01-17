FROM dunglas/frankenphp:1-php8.1-bookworm

# Установка расширений PHP для Laravel/MySQL
RUN install-php-extensions \
    pdo_mysql \
    mysqli \
    intl \
    zip \
    gd \
    opcache \
    redis \
    bcmath \
    mbstring

# Создание конфига phpMyAdmin без таймаута (внутренне для volume)
RUN mkdir -p /tmp/pma-config && \
    echo '<?php' > /tmp/pma-config/config.user.inc.php && \
    echo '$cfg["LoginCookieValidity"] = 86400 * 365;' >> /tmp/pma-config/config.user.inc.php && \
    echo '$cfg["ServerDefault"] = 1;' >> /tmp/pma-config/config.user.inc.php && \
    echo 'ini_set("session.gc_maxlifetime", 86400 * 365);' >> /tmp/pma-config/config.user.inc.php && \
    echo '?>' >> /tmp/pma-config/config.user.inc.php

WORKDIR /app
COPY . /app
