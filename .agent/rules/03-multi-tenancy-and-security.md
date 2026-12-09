# Multi-Tenancy & Concurrency Rules

1. **Single-Database Multi-Tenancy:**
   - Every tenant-specific table (`products`, `funnel_pages`, `orders`, `incomplete_leads`, `wallet_transactions`) MUST include an indexed `tenant_id` foreign key.
   - Every tenant-owned Eloquent Model MUST use the `App\Domains\Tenant\Traits\BelongsToTenant` trait, which applies a global scope filtering by `app('current_tenant')->id` and auto-assigns `tenant_id` on creation.

2. **Tenant Identification:**
   - Resolve the active store in `IdentifyTenant` middleware using the request host (matching either `{subdomain}.{central_domain}` or `custom_domain`).
   - Cache the resolved `Tenant` model in Redis for 1 hour (`tenant_host_{host}`) to avoid repeated DB queries.

3. **Concurrency & Atomic Locking:**
   - Always use Redis atomic locks (`Cache::lock()`) combined with `lockForUpdate()` when:
     - Deducting product stock during checkout (`stock_lock_product_{id}`).
     - Deducting or crediting a merchant's prepaid wallet balance (`wallet_lock_tenant_{id}`).