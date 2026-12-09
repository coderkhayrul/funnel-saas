# Service Pattern & Modular Architecture Rules

1. **Domain-Driven Directory Structure:**
   - Organize all business logic inside `app/Domains/{DomainName}/`:
     - `Tenant`, `Catalog`, `Funnel`, `Order`, `Courier`, `Wallet`, `Tracking`.
   - Each domain should contain its own `Services/`, `Events/`, `Listeners/`, `Jobs/`, and `Contracts/` (if applicable).

2. **Thin Controllers & Strict Service Layer:**
   - NEVER write business logic, database transactions, or complex queries inside Controllers or Livewire components.
   - Controllers must follow a 3-step flow:
     1. Validate input using a dedicated `FormRequest` class.
     2. Pass validated data to a `Service` class method.
     3. Return a Blade `view()`, `redirect()`, or `response()->json()`.

3. **Database Transactions:**
   - Any operation that modifies multiple tables (e.g., creating an order, decrementing product stock, and deducting wallet balance) MUST be wrapped inside `DB::transaction()`.