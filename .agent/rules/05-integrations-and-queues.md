# Third-Party Integrations & Queue Rules

1. **Adapter Pattern for Couriers & Payments:**
   - Define a strict `CourierInterface` in `app/Domains/Courier/Contracts/CourierInterface.php` with methods `createParcel(Order $order)` and `checkCustomerScore(string $phone)`.
   - Implement separate adapters (`SteadfastAdapter`, `PathaoAdapter`, `RedXAdapter`) resolved via `CourierManagerService`.
   - Encrypt all merchant API keys/secrets in the database using Laravel's `encrypted:array` cast.

2. **Asynchronous Event-Driven Workers:**
   - Never call external APIs (Meta CAPI, TikTok Events API, GA4, SMS/WhatsApp Gateways, Google Sheets Sync) synchronously during checkout.
   - Dispatch an `OrderCreated` event and process all external notifications/tracking via queued listeners (`implements ShouldQueue`) powered by Redis.