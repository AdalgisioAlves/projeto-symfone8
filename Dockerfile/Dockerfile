FROM dunglas/frankenphp:1-php8.4-bookworm

# Instala dependências do sistema
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libicu-dev \
    libzip-dev \
    && rm -rf /var/lib/apt/lists/*

# Instala extensões PHP exigidas pelo Symfony e MySQL
RUN install-php-extensions \
    pdo_mysql \
    intl \
    zip \
    opcache \
    apcu

# Instala o Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Instala o Symfony CLI
COPY --from=ghcr.io/symfony-cli/symfony-cli:latest /usr/local/bin/symfony /usr/local/bin/symfony

WORKDIR /app

# Configuração padrão do FrankenPHP para ambiente de desenvolvimento
ENV SERVER_NAME=:80
ENV APP_ENV=dev
