# Production VPS Deployment Checklist (Ubuntu 24.04 + PHP 8.3+ + MySQL + Redis + Caddy/Nginx)

## 1. Server Prerequisites
- Install PHP 8.3+ (`php8.3-fpm`, `php8.3-mysql`, `php8.3-redis`, `php8.3-mbstring`, `php8.3-xml`, `php8.3-curl`, `php8.3-zip`, `php8.3-gd`)
- Install MySQL 8.0+, Redis Server, Composer, Node.js 20+, Nginx, Supervisor, and Caddy (for On-Demand SSL on custom domains).

## 2. Application Setup
```bash
cd /var/www/funnel-saas
composer install --no-dev --optimize-autoloader
npm ci && npm run build
cp .env.example .env
php artisan key:generate
php artisan storage:link
```

## 3. Production `.env` Configuration
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
APP_CENTRAL_DOMAIN=yourdomain.com
SESSION_DRIVER=redis
CACHE_STORE=redis
QUEUE_CONNECTION=redis
REDIS_CLIENT=predis
```

## 4. Database Migrations & Seeders
```bash
php artisan migrate --force
php artisan db:seed --class=FunnelTemplateSeeder --force
# Optional for staging/demo only:
# php artisan db:seed --class=DemoSaaSSeeder --force
php artisan optimize
```

## 5. Wildcard DNS & Cloudflare Setup
- Point `A` record `@` -> `<SERVER_IP>`
- Point `A` record `*` -> `<SERVER_IP>` (wildcard subdomains `*.yourdomain.com`)
- For merchant custom domains, merchants add a `CNAME` pointing to `yourdomain.com` (or `A` record to `<SERVER_IP>`), then Super Admin verifies & activates from `/admin/domains`.

## 6. Nginx, Caddy On-Demand TLS & Supervisor
- Put Nginx behind Caddy on `127.0.0.1:8080` (changing `listen 8080` in `deploy/nginx.conf`), or run Caddy directly with `deploy/Caddyfile`.
- Copy `deploy/supervisor-worker.conf` to `/etc/supervisor/conf.d/funnel-saas-worker.conf` and run:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start funnel-saas-worker:*
```

## 7. Laravel Scheduler (Courier Sync Every 30 Minutes)
Add to `www-data` crontab (`crontab -u www-data -e`):
```cron
* * * * * cd /var/www/funnel-saas && php artisan schedule:run >> /dev/null 2>&1
```
