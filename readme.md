Dalt Framework
==============

Dalt is a PHP MVC framework with two example applications, a public website
and an administration panel.

**Historical status.** The available Git history runs from 29 December 2016
to 21 September 2018. It shows no later maintenance. Current support and
compatibility with modern PHP releases are unverified.

### Architecture

- The [frontend](frontend/public/index.php) and [backend](backend/public/index.php)
  have separate document roots. Each entry point loads Composer's autoloader,
  merges its application settings with the [shared configuration](common/config/main.php)
  and starts the same framework core.
- [Application](system/Core/Application.php) registers authentication in a
  dependency injection container and uses the router to select a controller
  in the application's namespace. The [controller](system/Core/Controller.php)
  sets up the view path and calls the selected action with route parameters.
  The application then sends the response headers and body.
- Both applications share the [User model](common/Models/User.php).
  Dalt's [base model](system/Core/Model.php) extends Eloquent.
  [Composer](composer.json) defines PSR-4 autoloading and requires
  `illuminate/database` 5.2.* and `psr/log` ~1.0.

### Историческая документация

Ниже сохранены примеры настройки и перечень технологий того времени.
При выборе версии PHP учитывайте требования зависимостей. Например,
для Illuminate Database в [composer.lock](composer.lock) указан минимум PHP 5.5.9.

### Установка

```sh
$ cd /path/to/htdocs
$ git clone https://github.com/volmir/dalt-framework.git
$ composer install
```

Путь к папке DocumentRoot (для настройки виртуальных хостов):

>для фронтеэнда: ./frontend/public

>для бекэнда: ./backend/public

Пример настройки виртуального хоста (Apache):

```apache
<VirtualHost *:80>
    <Directory "/var/www/dalt-framework">
        AllowOverride All
    </Directory>
    ServerName dalt-framework.local
    ServerAdmin webmaster@localhost
    DocumentRoot /var/www/dalt-framework/frontend/public
    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```

Пример настройки виртуального хоста (Nginx):

```nginx
upstream phpfcgi {
    server unix:/var/run/php/php7.0-fpm.sock;
}

server {
    listen 80;
    root /var/www/dalt-framework/frontend/public;
    index index.php;
    server_name dalt-framework.local;

    rewrite ^/index\.php/?(.*)$ /$1 permanent;

    location / {
        index index.php;
        try_files $uri @rewriteap;
    }

    location @rewriteap {
        rewrite  ^(.*)$ /index.php/$1 last;
    }

    location ~ ^/(index)\.php(/|$) {
        fastcgi_pass phpfcgi;
        fastcgi_split_path_info ^(.+\.php)(/.*)$;
        include fastcgi_params;
        fastcgi_param  SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

Доступы к БД сохранены в файле **./common/config/main.php**

Дамп базы данных находится в файле **./tests/_data/dump.sql**

Данные пользователя для логина на фронтэнд:

>Login: user

>Password: 111111


Данные пользователя для логина на бекэнд:

>Login: admin

>Password: 111111



### Используемые технологии:

 - Веб-сервер
 - PHP 5.5.* или PHP 7.*
 - MySql 5.5.*
 - Composer
 - Codeception
 - PhpUnit
 - Twitter Bootstrap 3.3.6
 - PSR
