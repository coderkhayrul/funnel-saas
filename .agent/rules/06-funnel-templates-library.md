# Unique Funnel Templates Library Rules (15 Templates)

1. **Template Architecture & Storage:**
   - The SaaS platform MUST ship with **15 unique, high-converting, Bangla-first landing page templates** ready for 1-click merchant import.
   - Store template metadata, default JSON block structures, and theme settings in a `funnel_templates` table (seeded via `Database\Seeders\FunnelTemplateSeeder`), so merchants can preview and clone any template into their `funnel_pages` table in 1 click.
   - Do NOT make templates identical clones with only text changes; each template must have its own distinct **Bootstrap 5 layout, color palette, typography hierarchy, and conversion blocks**.

2. **Mandatory 15 Unique Templates Registry:**
   Every template must include pre-filled realistic Bangla sales copy, placeholder product photography, bundle offer presets, and an integrated One-Step Checkout form:
   1. `panjabi-royal` — **Panjabi Landing Page** (Deep Maroon & Gold theme; lookbook gallery, fabric zoom, interactive Size Chart modal, size/color selector).
   2. `intelligence-book-combo` — **Intelligence Book Combo** (Bright Yellow & Navy theme; inside-page preview carousel, age-group learning grid, parent review cards).
   3. `portable-speaker-pro` — **Portable Bluetooth Speaker** (Dark Mode Slate & Neon Blue theme; battery/waterproof spec badges, unboxing video block, sound feature grid).
   4. `royal-attar-perfume` — **Attar & Luxury Perfume** (Black & Champagne Gold theme; Top/Middle/Base fragrance notes pyramid cards, longevity timeline, gift box selector).
   5. `food-safety-cover` — **5 Layer Food Safety Cover** (Fresh Mint Green & White theme; dust/fly protection before-after comparison, space-saving table diagram, multi-layer bundle).
   6. `iron-dish-rack` — **3 Layer Iron Drain Dish Rack** (Slate Grey & Orange theme; rust-proof coating proof, 3-tier capacity breakdown diagram, kitchen dimension guide).
   7. `luxury-leather-belt` — **Luxury Belt Landing Page** (Espresso Brown & Cream theme; auto-lock buckle showcase, leather grain zoom, authenticity guarantee seal).
   8. `digital-bundle-pro` — **Digital Landing Page Bundle** (Indigo & Violet gradient theme; **Digital Checkout Mode**—hides shipping zone & physical address fields, instant download value stack, module accordion).
   9. `herbal-sugar-infusion` — **Herbal Blood Sugar Infusion** (Forest Green & Earth Cream theme; natural herbs ingredient cards, daily usage routine, customer review screenshots).
   10. `smart-scalp-massager` — **Smart Scalp Massager** (Soft Teal & Pastel theme; 4-head rotation highlight, hair growth & relaxation benefits, waterproof & rechargeable badges).
   11. `stress-relief-oil` — **Stress Relief OIL** (Lavender & Deep Purple theme; headache/sleep/stress relief usage steps, essential oil breakdown, family saver combo).
   12. `organic-honey-combo` — **Organic Honey & Black Seed Combo** (Golden Honey & Dark Brown theme; lab purity certificate preview, raw honeycomb video block, 500g/1kg jar bundle).
   13. `posture-corrector-belt` — **Orthopedic Posture Corrector Belt** (Medical Blue & Clean White theme; spine/neck pain-point diagram, office/driving lifestyle cards, waist/chest size selector).
   14. `solar-motion-light` — **Solar Motion Sensor Security Light** (Night Black & Solar Yellow theme; day-vs-night brightness comparison, 3 lighting modes cards, IP65 waterproof badge, 2/4/6 pack deals).
   15. `herbal-hair-serum` — **Herbal Anti-Hairfall Oil & Serum** (Botanical Green & Gold theme; 15-day/30-day progress timeline, herbal ingredients grid, direct WhatsApp consultation button).

3. **Shared Conversion Core Across All Templates:**
   - Regardless of visual theme, every physical-product template must embed the `one_step_checkout` Blade component with:
     - **Quantity / Combo Bundle Selector** (e.g., 1 Pc, 2 Pcs Combo with Free Delivery, 3 Pcs Mega Saver) dynamically updating Alpine.js totals.
     - **Dynamic Delivery Zone Calculator** (Inside Dhaka vs Outside Dhaka, plus weight/quantity rules).
     - **Real-time Incomplete Lead Capture** triggered via Alpine.js when an 11-digit Bangladeshi phone number is entered.
   - Digital product templates (`digital-bundle-pro`) must automatically set `is_digital = true` on the checkout component to bypass shipping address and courier fee calculation.

4. **Strict UI Compliance:**
   - Build all 15 templates strictly using **Bootstrap 5.3+ grid/utilities**, **Bootstrap Icons**, custom scoped CSS variables (`--tpl-primary`, `--tpl-accent`, `--tpl-bg`), and **Alpine.js**—with zero Tailwind CSS and zero Livewire scripts on public storefront views.