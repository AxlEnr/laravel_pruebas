FROM ubuntu:24.04

LABEL maintainer="Taylor Otwell"

ARG WWWGROUP
ARG NODE_VERSION=22
# Cliente MySQL: usa el genérico de Ubuntu (suficiente para CLI "mysql").
# Si prefieres el de Oracle, cambia a: ARG MYSQL_CLIENT="mysql-client"
ARG MYSQL_CLIENT="default-mysql-client"

WORKDIR /var/www/html

ENV DEBIAN_FRONTEND=noninteractive
ENV TZ=UTC
ENV SUPERVISOR_PHP_COMMAND="/usr/bin/php -d variables_order=EGPCS /var/www/html/artisan serve --host=0.0.0.0 --port=80"
ENV SUPERVISOR_PHP_USER="sail"
ENV PLAYWRIGHT_BROWSERS_PATH=0 

# TZ
RUN ln -snf /usr/share/zoneinfo/$TZ /etc/localtime && echo $TZ > /etc/timezone

# APT tweaks (opcional)
RUN echo "Acquire::http::Pipeline-Depth 0;" > /etc/apt/apt.conf.d/99custom && \
    echo "Acquire::http::No-Cache true;" >> /etc/apt/apt.conf.d/99custom && \
    echo "Acquire::BrokenProxy true;" >> /etc/apt/apt.conf.d/99custom

# Paquetes base + PHP 8.4 (Ondrej) + Node (NodeSource) + Yarn + Composer + MySQL client
RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends gnupg gosu curl ca-certificates zip unzip git supervisor sqlite3 libcap2-bin libpng-dev python3 dnsutils librsvg2-bin fswatch ffmpeg nano; \
    install -d -m 0755 /etc/apt/keyrings; \
    \
    # PPA Ondrej PHP (Ubuntu Noble)
    curl -fsSL 'https://keyserver.ubuntu.com/pks/lookup?op=get&search=0xb8dc7e53946656efbce4c1dd71daeaab4ad4cab6' \
      | gpg --dearmor -o /etc/apt/keyrings/ppa_ondrej_php.gpg; \
    echo 'deb [signed-by=/etc/apt/keyrings/ppa_ondrej_php.gpg] https://ppa.launchpadcontent.net/ondrej/php/ubuntu noble main' \
      > /etc/apt/sources.list.d/ppa_ondrej_php.list; \
    \
    # NodeSource
    curl -fsSL https://deb.nodesource.com/gpgkey/nodesource-repo.gpg.key \
      | gpg --dearmor -o /etc/apt/keyrings/nodesource.gpg; \
    echo "deb [signed-by=/etc/apt/keyrings/nodesource.gpg] https://deb.nodesource.com/node_${NODE_VERSION}.x nodistro main" \
      > /etc/apt/sources.list.d/nodesource.list; \
    \
    # Yarn
    curl -fsSL https://dl.yarnpkg.com/debian/pubkey.gpg \
      | gpg --dearmor -o /etc/apt/keyrings/yarn.gpg; \
    echo 'deb [signed-by=/etc/apt/keyrings/yarn.gpg] https://dl.yarnpkg.com/debian stable main' \
      > /etc/apt/sources.list.d/yarn.list; \
    \
    # IMPORTANTE: NO añadimos PGDG (PostgreSQL). Nada de llaves ni repos.
    apt-get update; \
    \
    # PHP 8.4 (sin la extensión pgsql)
    apt-get install -y --no-install-recommends \
      php8.4-cli php8.4-dev \
      php8.4-sqlite3 php8.4-gd \
      php8.4-curl php8.4-mongodb \
      php8.4-imap php8.4-mysql php8.4-mbstring \
      php8.4-xml php8.4-zip php8.4-bcmath php8.4-soap \
      php8.4-intl php8.4-readline \
      php8.4-ldap \
      php8.4-msgpack php8.4-igbinary php8.4-redis php8.4-swoole \
      php8.4-memcached php8.4-pcov php8.4-imagick php8.4-xdebug; \
    \
    # Composer
    curl -sLS https://getcomposer.org/installer | php -- --install-dir=/usr/bin/ --filename=composer; \
    \
    # Node / npm / pnpm / bun / playwright deps
    apt-get install -y --no-install-recommends nodejs; \
    npm install -g npm pnpm bun; \
    npx playwright install-deps; \
    \
    # Yarn
    apt-get install -y --no-install-recommends yarn; \
    \
    # Cliente MySQL
    apt-get install -y --no-install-recommends ${MYSQL_CLIENT}; \
    \
    apt-get -y autoremove; \
    apt-get clean; \
    rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# Permitir a PHP8.4 escuchar en puerto 80 (artisan serve)
RUN setcap "cap_net_bind_service=+ep" /usr/bin/php8.4

# Usuario sail
RUN userdel -r ubuntu || true
RUN groupadd --force -g $WWWGROUP sail
RUN useradd -ms /bin/bash --no-user-group -g $WWWGROUP -u 1337 sail

# Archivos de arranque y config
COPY start-container /usr/local/bin/start-container
COPY supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY php.ini /etc/php/8.4/cli/conf.d/99-sail.ini
RUN chmod +x /usr/local/bin/start-container

EXPOSE 80/tcp
ENTRYPOINT ["start-container"]
