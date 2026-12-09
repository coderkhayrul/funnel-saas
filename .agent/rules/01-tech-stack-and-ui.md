# Tech Stack & Bootstrap UI Rules

1. **Core Stack:**
   - Backend: Latest Laravel (PHP 8.3+), MySQL/PostgreSQL, and Redis.
   - Frontend: Laravel Blade templates, **Bootstrap 5.3+ (Latest)** compiled via Vite + SASS, Bootstrap Icons (`bootstrap-icons`), and Alpine.js.
   - Dashboard Interactivity: Livewire 3 (for Merchant Admin Panel & Drag-and-Drop Funnel Builder only).

2. **Strict Bootstrap 5 Guidelines (NO Tailwind CSS):**
   - NEVER use Tailwind CSS classes (e.g., `flex`, `grid-cols-*`, `p-4`, `bg-blue-500`).
   - ALWAYS use standard Bootstrap 5 layout and utility classes (`container`, `row`, `col-12 col-md-6`, `d-flex`, `justify-content-between`, `gap-3`, `p-3`, `mb-3`, `card`, `btn btn-primary`, `form-control`).
   - Configure `Illuminate\Pagination\Paginator::useBootstrapFive();` inside `AppServiceProvider::boot()`.

3. **Mobile-First & Bangla Typography:**
   - Design all storefront landing pages and checkout forms mobile-first (over 85% of traffic comes from mobile).
   - Ensure clean support for Bangla Unicode fonts (e.g., Hind Siliguri / Noto Sans Bengali) alongside Bootstrap's responsive typography.