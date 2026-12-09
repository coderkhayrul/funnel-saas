# Merchant Daily Operations, Profit Analytics & Automated Billing Rules

1. **Central SaaS Landing Page & 30-Second Onboarding:**
   - Build a high-converting Bootstrap 5 public homepage (`/` on `APP_CENTRAL_DOMAIN`) showcasing features, live previews of the 15 funnel templates, pay-as-you-go pricing (`৳99/mo + ৳1/order`), and FAQ.
   - Implement `StoreOnboardingService`: when a new merchant registers with Name, Phone/Email, Password, and Store Name, atomically create the `User`, `Tenant` (auto-slugified subdomain), credit `৳50` signup bonus to `wallet_transactions`, and clone 1 default starter funnel page so the store works immediately.

2. **Automated & Manual Payment Gateways (Adapter Pattern):**
   - Implement `PaymentGatewayInterface` in `app/Domains/Billing/Contracts/` with adapters for `ManualTrxAdapter` (bKash/Nagad Send Money TrxID) and automated gateways (`UddoktaPayAdapter` / `BkashTokenizedAdapter` / `SslCommerzAdapter`) supporting sandbox mode.
   - Support dual payment flows:
     1. Merchant recharging their SaaS prepaid wallet.
     2. End customers paying advance delivery charge or full order amount on a merchant's storefront using the merchant's own encrypted gateway keys.

3. **Order Operations & Bulk Invoice Printing:**
   - Provide an Order Management dashboard with status tabs (`All`, `Pending`, `Confirmed`, `Ready to Ship`, `Shipped`, `Delivered`, `Returned`, `Cancelled`), bulk status updater, and Fraud Risk score badges.
   - Build a print-optimized Bootstrap 5 **Bulk Invoice View** (`/dashboard/orders/print-invoices`) supporting both A4 (3-per-page) and Thermal POS (80mm) layouts with order barcodes/QR codes.

4. **Incomplete Lead Recovery & Net Profit Calculator:**
   - Incomplete Leads table must provide 1-click **Call** (`tel:`) and 1-click **WhatsApp Follow-up** (`https://wa.me/88...` with pre-filled Bangla recovery text) plus a 1-click **"Convert to Order"** action.
   - Build `ProfitAnalyticsService`: allow merchants to log daily Ad Spend (`$ USD` auto-converted to `BDT` via configurable dollar rate) and calculate true **Net Profit & ROAS** (`Revenue - Product Purchase Cost - Delivery Charge - Return Loss - Ad Spend`).

5. **Store Staff Role-Based Access Control (RBAC):**
   - Create a `tenant_staff` pivot/table allowing store owners to invite team members (e.g., `Manager`, `Order Moderator`) with granular permissions (`manage_orders`, `manage_products`, `view_profit`, `manage_settings`).