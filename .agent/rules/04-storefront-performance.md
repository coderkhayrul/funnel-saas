# Storefront Speed & Blade Caching Rules

1. **Zero-Bloat Public Storefront:**
   - Do NOT include Livewire scripts or heavy JS libraries on public landing pages (`storefront.*` routes).
   - Render funnel blocks using Blade dynamic components (`<x-dynamic-component :component="'funnel-blocks.' . $block['type']" />`), Bootstrap 5 CSS, and lightweight Alpine.js.

2. **Full-Page HTML Caching:**
   - Cache the rendered HTML output of published funnel pages in Redis under the key `rendered_funnel_{tenant_id}_{slug}`.
   - Automatically invalidate (`Cache::forget`) this key whenever the merchant updates the funnel page, product price, or stock status.

3. **Stateless Form & Lead Capture on Cached Pages:**
   - Because storefront HTML is cached, obtain CSRF tokens dynamically via the `XSRF-TOKEN` cookie in Alpine.js `fetch()` calls (for Incomplete Lead Capture and Checkout) rather than relying solely on static `@csrf` inputs.