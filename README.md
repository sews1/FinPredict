# FinPredict
Sistem pencatatan arus kas keuangan pribadi dengan AI konsultan

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Deploy for free with Alwaysdata

Alwaysdata Free supports personal projects without a credit card or time limit. Its published limits are 1 GB disk, 256 MB RAM, 1/4 CPU, and three days of backups. It provides PHP 8.3, SSH, Composer, and managed MariaDB/MySQL, which matches this application's MySQL configuration. See the [Free plan](https://www.alwaysdata.com/en/offers/), [PHP documentation](https://help.alwaysdata.com/en/web-hosting/languages/php/), and [database documentation](https://help.alwaysdata.com/en/web-hosting/databases/).

### First deployment

1. Use a PHP 8.x version allowed by `composer.json` and Node.js 22 or later. The current Alwaysdata Free subscription was verified with PHP 8.5 and Node.js 24.
2. Create a MariaDB/MySQL database and user in **Databases > MySQL**. Keep the assigned database name, username, and password private.
3. Use an SSH user for the account (the default user is sufficient), connect, and clone this public repository:

   ```sh
   git clone https://github.com/sews1/FinPredict.git finpredict
   cd ~/finpredict
   cp .env.example .env
   composer install --no-dev --optimize-autoloader --no-interaction
   npm ci
   npm run build
   ```

4. Edit `.env` on the server with the production URL and database credentials:

   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://<account>.alwaysdata.net
   DB_CONNECTION=mysql
   DB_HOST=mysql-<account>.alwaysdata.net
   DB_PORT=3306
   DB_DATABASE=<database>
   DB_USERNAME=<database-user>
   DB_PASSWORD=<database-password>
   SESSION_SECURE_COOKIE=true
   ```

   Keep `OPENROUTER_API_KEY` empty unless the AI consultant is needed; if enabling it, use a newly issued key and enter it only on the server.
5. Generate an application key and initialize the empty database:

   ```sh
   php artisan key:generate
   php artisan migrate --seed --force
   php artisan storage:link
   php artisan optimize
   ```

6. In **Web > Sites**, edit the existing PHP site or add a free `alwaysdata.net` address. Set its root directory to `/home/<account>/finpredict/public` and enable SSL before using the HTTPS URL. The site's document root must be Laravel's `public` directory, not the repository root.

The database connection host is `mysql-<account>.alwaysdata.net` on port `3306`; use the exact database name and user shown in the Alwaysdata panel. The cloud database starts empty: local MySQL data is not copied. `.env` is excluded from Git; never put production credentials in `.env.example`.

The repository still contains the earlier Render Blueprint files, but no Render service or Neon database was created. Render's dashboard requested card verification, so use the Alwaysdata steps above for this cardless deployment.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
