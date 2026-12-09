# Tech Stack & Bootstrap UI Rules

1. **Core Stack:**
   - Backend: Latest Laravel (PHP 8.3+), MySQL/PostgreSQL, and Redis.
   - Frontend: Laravel Blade templates, **Bootstrap 5.3+ (Latest)** compiled via Vite + SASS, Bootstrap Icons (`bootstrap-icons`), and Alpine.js.
   - Dashboard Interactivity: Livewire 3 (for Merchant Admin Panel & Drag-and-Drop Funnel Builder only).

2. **Strict Bootstrap 5 Guidelines (NO Tailwind CSS):**
   - NEVER use Tailwind CSS classes (e.g., `flex`, `grid-cols-*`, `p-4`, `bg-blue-500`).
   - Configure `Illuminate\Pagination\Paginator::useBootstrapFive();` inside `AppServiceProvider::boot()`.

3. **Mandatory Flex, Row & Column Layout Architecture:**
   - Build EVERY page layout, section, card grid, navbar, sidebar, and form structure strictly using Bootstrap 5's **Grid System (`container` / `container-fluid`, `row`, `col-12 col-md-* col-lg-*`, `g-*`)** and **Flexbox Utilities (`d-flex`, `flex-column`, `flex-md-row`, `justify-content-*`, `align-items-*`, `flex-wrap`, `gap-*`)**.
   - Never place `.col-*` elements without a direct `.row` parent, and always keep `.row` inside a `.container` or `.container-fluid` wrapper.
   - Do NOT use legacy CSS `float`, manual `display: grid`, or hardcoded pixel widths/positioning—use Bootstrap's `row`/`col` and `d-flex` classes for all alignment and responsiveness.

4. **Mobile-First & Bangla Typography:**
   - Design all storefront landing pages and checkout forms mobile-first (`col-12` default on mobile, scaling cleanly to `col-md-*` and `col-lg-*`), since over 85% of traffic comes from mobile devices.
   - Load clean Bangla Unicode fonts (Hind Siliguri / Noto Sans Bengali) alongside Bootstrap's responsive typography.