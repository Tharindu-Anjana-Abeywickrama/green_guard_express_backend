Backend Setup & Security Notes

Quick start

  composer install
  cp .env.example .env
  php artisan key:generate
  php artisan migrate --seed
  php artisan storage:link

Local database setup (MySQL)

1. Create database `green_db` and grant privileges to `root` (local default):

  CREATE DATABASE IF NOT EXISTS `green_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  GRANT ALL PRIVILEGES ON `green_db`.* TO 'root'@'localhost';

2. Ensure `backend/.env` has:

  DB_DATABASE=green_db
  DB_USERNAME=root
  DB_PASSWORD=

3. Run migrations:

  php artisan migrate --seed


Run tests

  ./vendor/bin/phpunit

Security and best-practices applied

- API rate limiting: `throttle:60,1` applied to `routes/api.php`.
- Secure HTTP headers: `App\Http\Middleware\SecureHeaders` added and registered.
- Authentication: uses Sanctum for token auth (login creates personal access token).
- Input validation: A dedicated FormRequest classes are used across controllers.
- OrderService uses DB transactions and row locking for stock safety.

Recommended next steps for production

- Set `APP_ENV=production`, `APP_DEBUG=false` and provide strong `APP_KEY`.
- Configure HTTPS and TrustProxies properly (`TRUSTED_PROXIES`, `TRUSTED_HOSTS`).
- Set up queue worker, scheduled tasks, and backups for the database.
- Add monitoring/alerts (Sentry, NewRelic) and a CI pipeline that runs tests.
