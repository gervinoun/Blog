# Blog

A Laravel 13 blog project based on the structure and functionality of the
[teacher's reference project](https://github.com/Kasparsu/ta24ablog).

## Requirements

- PHP 8.4.1 or later, but earlier than PHP 9. Although `composer.json` allows
  `^8.3`, the locked Symfony 8.1.11 dependencies require PHP 8.4.1 or later.
- Composer 2.x. Composer 2.11.1 was used to verify this guide; Laravel requires
  Composer runtime API `^2.2`.
- Bun 1.3.6 was tested with this project. The project does not pin a Bun version.
- Docker Engine or Docker Desktop with the Docker Compose plugin, if you want to
  run the included MariaDB service. The repository does not pin a Docker or
  MariaDB version.
- The PHP CLI extensions used by Laravel and the locked dependencies:
  `ctype`, `dom`, `fileinfo`, `filter`, `hash`, `iconv`, `json`, `libxml`,
  `mbstring`, `openssl`, `pcre`, `phar`, `session`, `tokenizer`, `xml`, and
  `xmlwriter`. MariaDB also requires `PDO` and `pdo_mysql`. The cURL extension
  is recommended for HTTP clients.

Check the PHP version and which configuration file the command-line PHP uses:

```bash
php --version
php --ini
php -m
```

If an extension is missing, enable it in the `php.ini` file shown by `php --ini`
for the CLI PHP installation. Composer will also report missing platform
requirements during installation.

The JavaScript dependencies are installed with Bun below, so Node.js and npm are
not needed for this setup. The repository currently tracks an npm
`package-lock.json`; Bun imports it and creates `bun.lock`. Laravel detects that
file and uses Bun for the Vite development process.

## Local setup

Clone the repository and enter its directory:

```bash
git clone https://github.com/gervinoun/Blog.git
cd Blog
```

Install the PHP and JavaScript dependencies:

```bash
composer install
bun install
```

Create the local environment file from the checked-in example.

PowerShell:

```powershell
Copy-Item .env.example .env
```

Bash or Git Bash:

```bash
cp .env.example .env
```

Start the MariaDB service defined in Docker Compose:

```bash
docker compose up -d db
docker compose ps
docker compose logs --follow db
```

Wait for MariaDB to report that it is ready for connections, then stop following
the logs with Ctrl+C. The database uses a named Docker volume, so it persists
between starts. Do not remove that volume if you want to keep its data.

The public sample database settings in `.env.example` match the Compose
configuration. Make sure the following values are present in `.env`:

```dotenv
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=33062
DB_DATABASE=blog
DB_USERNAME=root
DB_PASSWORD=example
```

The host port is `33062` (mapped to MariaDB's container port `3306`). These are
development-only example credentials; do not use them in production.

Generate the application key and apply pending migrations:

```bash
php artisan key:generate
php artisan migrate
```

Seeding is optional. It creates a local test user and 1,000 sample posts:

```bash
php artisan db:seed
```

Start the Laravel development processes:

```bash
composer run dev
```

This runs the Laravel server, the queue listener, and the Vite development
server. After Bun has created `bun.lock`, the frontend process uses:

```text
php artisan serve
php artisan queue:listen --tries=1 --timeout=0
bun run dev
```

Wait until the terminal reports that the Laravel server is running and Vite is
ready, then open the application at **http://127.0.0.1:8000**. Keep the
development process running in the terminal while using the site; press Ctrl+C
to stop it.

## Authentication

Laravel Breeze's Blade stack provides registration at `/register`, login at
`/login`, and logout from the authenticated navigation. Authenticated users are
sent to `/dashboard`; email verification is required to access it.
