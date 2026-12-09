# Super Admin Panel & Platform Governance Rules

1. **Access Control & Central Domain Isolation:**
   - The Super Admin Panel MUST ONLY be accessible on the central domain (`APP_CENTRAL_DOMAIN`, e.g., `funnel-saas.localhost`) under the `/admin` URL prefix (`admin.*` named routes).
   - Never allow `/admin` routes to load when `app()->bound('current_tenant')` is true (subdomains or custom domains must abort with 404).
   - Add an `is_super_admin` (boolean, default `false`) column to the `users` table and protect all admin routes with `auth` and a strict `EnsureSuperAdmin` middleware.
   - Use a dedicated Bootstrap 5 layout (`resources/views/layouts/admin.blade.php`) with a dark/slate sidebar, distinct from the Merchant Dashboard (`layouts/dashboard.blade.php`).

2. **Strict Service Layer (`App\Domains\Admin\Services\`):**
   - Keep all Admin Controllers thin. Place all platform-level business logic inside dedicated services:
     - `AdminAnalyticsService`: Platform-wide KPIs (Total Merchants, Active Stores, Total Orders, GMV, SaaS Revenue from order fees & top-ups, daily signup/revenue trends).
     - `TenantManagementService`: Search/filter tenants, toggle store status (`is_active`), customize `per_order_fee` per merchant, adjust wallet balances via `WalletService`, and immediately purge Redis cache (`Cache::forget("tenant_host_{$host}")`) on updates.
     - `DomainVerificationService`: Review merchant custom domains, verify DNS A/CNAME records pointing to the SaaS server, activate custom domains, and clear host caches.
     - `BillingApprovalService`: Review manual bKash/Nagad/Bank wallet top-up requests (`wallet_topup_requests` table), approve/reject with audit notes, and atomically credit the tenant's wallet.
     - `SystemConfigService`: Manage encrypted global API settings (`system_settings` table) for default SMS/WhatsApp gateways, central Fraud Score API keys, default signup bonus (`৳50`), and global blacklisted fraud phone numbers.

3. **Safe Cross-Tenant Queries & Impersonation:**
   - When querying tenant-scoped models (`Order`, `Product`, `FunnelPage`, `WalletTransaction`) inside Super Admin services, explicitly use `::withoutGlobalScope('tenant')` to prevent accidental empty results or scope conflicts.
   - Implement **Safe Merchant Impersonation ("Login as Merchant")**: allow Super Admins to log into any merchant's dashboard to troubleshoot issues, storing `impersonator_id` in the session and displaying a prominent Bootstrap warning banner with a 1-click "Return to Super Admin" button.

4. **Platform Management Modules (Mandatory UI Views):**
   - **Dashboard Overview:** KPI cards, recent merchant signups, low-wallet merchants alert, and failed queue jobs counter.
   - **Merchants & Stores Manager:** Paginated Bootstrap 5 table with search, status toggle, custom `per_order_fee` modal, manual wallet credit/debit modal, and "Login as Merchant" action.
   - **Wallet Top-Up & Ledger:** Approve/reject pending recharge requests (TrxID verification) and inspect the platform-wide `wallet_transactions` audit log.
   - **Custom Domains Queue:** DNS check button and 1-click domain activation for merchant custom domains.
   - **Funnel Templates CMS:** CRUD interface to manage the 15+ central `funnel_templates` (edit JSON blocks, theme colors, active status, and preview).
   - **Global Fraud Shield & Settings:** Manage shared fraud phone blacklist and platform-wide gateway/trial settings.

5. **UI Compliance:**
   - Build all Super Admin views strictly with **Bootstrap 5.3+**, **Bootstrap Icons**, and **Livewire 3 / Alpine.js** (zero Tailwind CSS).