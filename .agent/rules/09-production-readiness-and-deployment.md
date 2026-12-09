# Production Readiness, Scheduling & Deployment Rules

1. **Graceful Store States & Custom Error Pages:**
   - Create clean Bootstrap 5 error views (`resources/views/errors/404.blade.php`, `500.blade.php`, and `store-unavailable.blade.php`).
   - If a store is suspended (`is_active = false`) or a merchant's wallet balance drops below their `per_order_fee`, show a polite maintenance/unavailable screen on public storefront routes without exposing system errors.

2. **Automated Courier Status Sync (Laravel Scheduler):**
   - Register a scheduled command (`courier:sync-statuses`) in `routes/console.php` (Laravel 11/12 standard) running every 30 minutes to poll active `shipped` consignments from Steadfast/Pathao/RedX and auto-update order statuses to `delivered` or `returned`.

3. **Server Deployment Blueprint (`deploy/` Directory):**
   - Generate production-ready server configuration templates inside a `deploy/` folder at project root:
     - `deploy/nginx.conf` (optimized for Laravel + Redis + wildcard subdomains).
     - `deploy/Caddyfile` (for zero-config On-Demand TLS / automatic SSL on merchant custom domains).
     - `deploy/supervisor-worker.conf` (to keep `php artisan queue:work redis` running 24/7).
     - `deploy/DEPLOY.md` (step-by-step VPS deployment checklist).

4. **Complete Demo Data Seeder (`DemoSaaSSeeder`):**
   - Include a dedicated `DemoSaaSSeeder` that populates 1 Super Admin, 2 demo merchants (`demo1.funnel-saas.localhost`, `demo2.funnel-saas.localhost`), all 15 funnel templates, sample products, realistic orders, incomplete leads, and ad-spend logs so the platform can be fully tested immediately after installation.