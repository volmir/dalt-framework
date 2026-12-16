Dalt Framework
==============

Dalt is a PHP MVC framework with two example applications, a public website
and an administration panel.

**Historical status.** The original project history spans 29 December 2016
to 21 September 2018, before the later documentation updates. This snapshot
is for isolated local study only. Compatibility with current PHP, Composer
and MySQL versions has not been verified. Do not use it in production.

Licensed under the [MIT License](LICENSE).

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

### Historical requirements and limitations

The original instructions listed PHP 5.5.x or 7.x and MySQL 5.5.x.
These versions are obsolete. Use an isolated local environment and fictional data.

- The applications need Composer, PHP with PDO MySQL (`pdo_mysql`) and
  `mbstring`. The [lockfile](composer.lock) pins Illuminate Database 5.2.45,
  which requires PHP ≥ 5.5.9. Illuminate Support requires `ext-mbstring`.
- The dump came from MySQL 5.7.17. The unique index on `email VARCHAR(256)`
  can require 768 bytes with three-byte `utf8`. Table creation can fail on
  InnoDB configurations with a 767-byte key limit, including older MySQL 5.5
  installations. Check the limit for your version and row format before import.
- The [frontend](frontend/System/Asset.php) and [backend](backend/System/Asset.php)
  load Bootstrap 3.3.6 and jQuery 1.11.3 from external CDNs.
  [Registration](frontend/Controllers/RegistrationController.php) also uses
  a CDN-hosted form validator. Styling and client-side validation may be
  unavailable offline.

### Local installation

```sh
$ cd /path/to/htdocs
$ git clone https://github.com/volmir/dalt-framework.git
$ cd dalt-framework
$ composer install
```

### Database and local accounts

**Warning** — [dump.sql](tests/_data/dump.sql) runs `DROP TABLE` on `log`
and `users`, destroying any data in those tables. Create a separate, empty
local database and verify the selected database before importing the schema.

Create a dedicated MySQL account with access limited to this database.
Set all four variables for the PHP processes serving both applications.
Use local web server or PHP-FPM pool settings outside the repository.

| Variable | Local setting |
| --- | --- |
| `DALT_DB_HOST` | MySQL host, e.g. `127.0.0.1` |
| `DALT_DB_NAME` | Name of the empty database, e.g. `dalt_local` |
| `DALT_DB_USER` | Name of the dedicated MySQL account |
| `DALT_DB_PASSWORD` | A unique password for that account |

The [shared configuration](common/config/main.php) reads these settings with
`getenv()` and stops startup if any are missing or empty. There is no automatic
`.env` loader. [Environment](system/Core/Environment.php) selects `development`
when `SERVER_ADDR` is `127.0.0.1` and `production` for other addresses. Both
profiles read the same process variables. Both entry points hide PHP errors
by default. Set `DALT_DISPLAY_ERRORS=1` only for isolated local debugging.

The dump contains no accounts. Once the hosts below are configured, open
`http://work.local/registration/` and register with fictional details and a
new, local-only password. [User::add()](common/Models/User.php) stores the
result of `password_hash()` in `VARCHAR(255)`. [Auth](system/Core/Auth.php)
checks it with `password_verify()`. Registration creates an active regular
user. To explore the [admin panel](backend/Controllers/LoginController.php),
set `type = 2` only on your own local row and keep `status = 1`.

### Local virtual hosts

Add `127.0.0.1 work.local backend.work.local` to your local hosts file.
Use separate document roots and restrict access to the local machine.

| URL | Document root | Referenced by |
| --- | --- | --- |
| `http://work.local/` | `frontend/public` | [frontendUrl](backend/config/main.php) |
| `http://backend.work.local/` | `backend/public` | [backendUrl](frontend/config/main.php) |

The examples below show the frontend. For the second virtual host, replace
`work.local` with `backend.work.local` and `frontend/public` with `backend/public`.
Adjust paths to match your checkout and PHP installation.

#### Apache 2.4

Enable `mod_rewrite` for the supplied `.htaccess` files and configure a PHP handler.

```apache
<VirtualHost 127.0.0.1:80>
    <Directory "/var/www/dalt-framework/frontend/public">
        AllowOverride All
        Require local
    </Directory>
    ServerName work.local
    DocumentRoot /var/www/dalt-framework/frontend/public
    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```

#### Nginx

Define the upstream once and use a separate `server` block for each host.
The socket path is an example from the PHP 7.0 era.

```nginx
upstream phpfcgi {
    server unix:/var/run/php/php7.0-fpm.sock;
}

server {
    listen 127.0.0.1:80;
    root /var/www/dalt-framework/frontend/public;
    index index.php;
    server_name work.local;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /index.php {
        fastcgi_pass phpfcgi;
        include fastcgi_params;
        fastcgi_param  SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

### Historical tests

The [tests](tests) directory contains Codeception scenarios and legacy PHPUnit
tests. Neither tool is declared in the project dependencies, so `composer install`
alone does not provide the test stack. The [test bootstrap](tests/_bootstrap.php)
registers outdated namespace mappings and resolves `../../common/` outside
the repository.

[PhpBrowser](tests/acceptance.suite.yml) expects `http://work.local/`.
The Db module in [codeception.yml](codeception.yml) has separate settings
and references the same destructive dump. The [login scenario](tests/acceptance/LoginTestCept.php)
assumes a fixture account that the schema no longer creates. The historical
test environment has not been restored or verified.
