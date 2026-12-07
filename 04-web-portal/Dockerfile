FROM php:8.4-apache
RUN docker-php-ext-install mysqli

# Настройки PHP для веб-портала (файл подхватывается автоматически из conf.d):
#  - загрузка файлов: PDF до 10 МБ (post_max_size чуть больше — в тело запроса входит ещё и разметка формы);
#  - сессии: strict_mode — сервер не принимает «придуманные» клиентом id сессий,
#    httponly — JavaScript не может прочитать cookie сессии (защита от кражи через XSS),
#    samesite=Lax — cookie не отправляется при POST-запросах с чужих сайтов (защита от CSRF).
RUN { \
      echo 'upload_max_filesize = 10M'; \
      echo 'post_max_size = 12M'; \
      echo 'session.use_strict_mode = 1'; \
      echo 'session.use_only_cookies = 1'; \
      echo 'session.cookie_httponly = 1'; \
      echo 'session.cookie_samesite = Lax'; \
      echo 'session.gc_maxlifetime = 1440'; \
      echo 'display_errors = Off'; \
      echo 'log_errors = On'; \
    } > /usr/local/etc/php/conf.d/portal.ini

# Папка для загруженных PDF — вне корня сайта (/var/www/html), поэтому напрямую из браузера недоступна.
# Владелец www-data — пользователь, от имени которого Apache запускает PHP, иначе запись запрещена.
RUN mkdir -p /var/www/uploads && chown www-data:www-data /var/www/uploads
