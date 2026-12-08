# R.M. Amenya & Company Advocates

Public website for [R.M. Amenya & Company Advocates](https://rmamenyaandcoadvocates.com), a founder-led law firm in Westlands, Nairobi.

- **Repo:** https://github.com/Felixombui/rmamenyaandadvocates
- **Stack:** Laravel 12, PHP 8.2+, Blade
- **Contact:** 0717 409 202 (call / WhatsApp) · 0184 315 957 (office)

## Local preview

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan serve
```

Open http://127.0.0.1:8000

## Production (cPanel / shared PHP hosting)

1. PHP **8.2 or newer**. Point the domain document root at the **`public`** folder. If the host cannot do that, the root `index.php` and `.htaccess` still route traffic into `public`.
2. Upload the project (or clone from GitHub). Do not upload `.env` from a local machine; create one on the server.
3. On the server:

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate --force
```

4. Set in `.env`:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://rmamenyaandcoadvocates.com
SITE_PUBLIC_URL=https://rmamenyaandcoadvocates.com
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

5. Make `storage` and `bootstrap/cache` writable, then:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

The enquiry form opens WhatsApp with a pre-filled message. No database is required for the public site.
