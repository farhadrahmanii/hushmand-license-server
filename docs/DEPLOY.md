# VPS deploy — Hushmand License Server

## Quick fix: `touch(): Utime failed: Operation not permitted`

This means **PHP (www-data) cannot write** to `storage/`, `bootstrap/cache/`, or `database/database.sqlite`.

Run on the VPS (replace path and user if different):

```bash
cd /var/www/hushmand-license-server   # your app path

# Web server user is usually www-data (nginx/php-fpm on Debian/Ubuntu)
sudo mkdir -p storage/framework/{cache/data,sessions,views} storage/logs bootstrap/cache database
sudo touch database/database.sqlite

sudo chown -R www-data:www-data storage bootstrap/cache database
sudo chmod -R ug+rwx storage bootstrap/cache
sudo chmod 775 database
sudo chmod 664 database/database.sqlite

php artisan migrate --force
php artisan config:clear
php artisan view:clear
```

Then reload PHP-FPM:

```bash
sudo systemctl reload php8.4-fpm
```

Open `http://license.hushmand.tech:8080/login` again.

### Common causes

| Cause | Fix |
|-------|-----|
| Deployed as `root`, PHP runs as `www-data` | `chown` as above |
| `config:cache` run as root | `chown` bootstrap/cache to www-data |
| SQLite file not writable | `chmod 664 database/database.sqlite` + writable `database/` dir |
| Missing framework subdirs | `mkdir -p storage/framework/cache/data` |

### Use deploy script (recommended)

```bash
cd /var/www/hushmand-license-server
chmod +x deploy.sh
sudo WEB_USER=www-data ./deploy.sh
```

Run `./deploy.sh` as root or with sudo so `chown` works.

## `.env` production checklist

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=http://license.hushmand.tech:8080
LICENSE_ISSUER=http://license.hushmand.tech:8080

DB_CONNECTION=sqlite
# or MySQL — then run migrations and skip sqlite touch

SESSION_DRIVER=database
CACHE_STORE=database
```

After first deploy:

```bash
php artisan license:admin:ensure   # if admin login missing
php artisan db:seed --class=LicenseCatalogSeeder --force
```
