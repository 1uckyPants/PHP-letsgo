FROM php:8.3-cli

# Установим cron и PHP расширения
RUN docker-php-ext-install pdo pdo_mysql

# Копируем crontab
COPY crontab /etc/crontabs/root

# Права и лог
RUN mkdir /var/log/cron

# Запуск cron в foreground
CMD ["cron", "-f"]