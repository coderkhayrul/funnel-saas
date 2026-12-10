<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ ($cachedPage ?? false) ? '__CSRF_TOKEN__' : csrf_token() }}">

    <title>@yield('title', $currentTenant->store_name ?? config('app.name', 'Storefront'))</title>
    @stack('meta')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('theme-vars')
    @stack('styles')

    @php
        $trackingConfig = isset($currentTenant) && $currentTenant instanceof \App\Models\Tenant
            ? ($currentTenant->tracking_config ?? [])
            : [];
        $metaPixelId = trim((string) ($trackingConfig['meta_pixel_id'] ?? ''));
        $tiktokPixelId = trim((string) ($trackingConfig['tiktok_pixel_id'] ?? ''));
        $ga4Id = trim((string) ($trackingConfig['ga4_measurement_id'] ?? ''));
    @endphp

    @if($metaPixelId !== '')
        <script>
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
            n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window, document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', @js($metaPixelId));
            fbq('track', 'PageView');
        </script>
    @endif

    @if($tiktokPixelId !== '')
        <script>
            !function(w,d,t){w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"];ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e};ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{};ttq._i[e]=[];ttq._i[e]._u=i;ttq._t=ttq._t||{};ttq._t[e]=+new Date;ttq._o=ttq._o||{};ttq._o[e]=n||{};var o=document.createElement("script");o.type="text/javascript";o.async=!0;o.src=i+"?sdkid="+e+"&lib="+t;var a=document.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};ttq.load(@js($tiktokPixelId));ttq.page();}(window,document,'ttq');
        </script>
    @endif

    @if($ga4Id !== '')
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4Id }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @js($ga4Id));
        </script>
    @endif
</head>
<body class="d-flex flex-column min-vh-100 pb-5 mb-3 pb-lg-0 mb-lg-0" style="background-color: var(--tpl-bg, #ffffff);">
    <main class="flex-grow-1 overflow-x-hidden">
        @yield('content')
    </main>

    <footer class="border-top py-4 mt-auto bg-light">
        <div class="container">
            <div class="row gy-2 align-items-center text-center text-md-start">
                <div class="col-12 col-md-6 small text-muted">
                    <span>&copy; {{ date('Y') }} {{ $currentTenant->store_name ?? config('app.name') }}. All rights reserved.</span>
                </div>
                <div class="col-12 col-md-6 d-flex justify-content-center justify-content-md-end gap-3 small text-muted">
                    <span>Cash on Delivery Available</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        window.getXsrfToken = function () {
            const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
            return match ? decodeURIComponent(match[1]) : '';
        };

        window.syncCsrfTokenInputs = function (tokenValue) {
            const meta = document.querySelector('meta[name="csrf-token"]');
            const token = tokenValue || (meta ? meta.getAttribute('content') : '');
            if (!token || token === '__CSRF_TOKEN__') {
                return;
            }
            if (meta && tokenValue) {
                meta.setAttribute('content', token);
            }
            document.querySelectorAll('input[name="_token"][data-csrf-sync]').forEach((input) => {
                input.value = token;
            });
        };

        document.addEventListener('DOMContentLoaded', () => window.syncCsrfTokenInputs());
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                fetch('/csrf-token', { headers: { 'Accept': 'application/json' } })
                    .then((res) => res.ok ? res.json() : null)
                    .then((data) => {
                        if (data && data.token) {
                            window.syncCsrfTokenInputs(data.token);
                        }
                    })
                    .catch(() => {});
            }
        });

        // Fallback inline Alpine registration for cached storefronts
        document.addEventListener('alpine:init', () => {
            if (!window.Alpine || window.__oneStepCheckoutRegistered) {
                return;
            }
            window.__oneStepCheckoutRegistered = true;
            window.Alpine.data('oneStepCheckout', (config = {}) => ({
                isDigital: Boolean(config.isDigital),
                preview: Boolean(config.preview),
                bundles: Array.isArray(config.bundles) && config.bundles.length
                    ? config.bundles
                    : [{ qty: 1, label: '১ পিস রেগুলার প্যাক', price: 990, free_delivery: false, badge: 'Standard' }],
                funnelPageId: config.funnelPageId ?? null,
                selectedIndex: 0,
                deliveryZone: 'inside_dhaka',
                insideFee: Number(config.insideFee ?? 60),
                outsideFee: Number(config.outsideFee ?? 120),
                customerName: '',
                customerPhone: '',
                customerAddress: '',
                selectedSize: '',
                selectedColor: '',
                leadSentFor: '',
                submitting: false,
                orderMessage: '',
                get activeBundle() {
                    return this.bundles[this.selectedIndex] || this.bundles[0];
                },
                get subtotal() {
                    return Number(this.activeBundle?.price || 0);
                },
                get deliveryCharge() {
                    if (this.isDigital || this.activeBundle?.free_delivery) {
                        return 0;
                    }
                    return this.deliveryZone === 'inside_dhaka' ? this.insideFee : this.outsideFee;
                },
                get totalAmount() {
                    return this.subtotal + this.deliveryCharge;
                },
                handleVariantEvent(detail = {}) {
                    this.selectedSize = detail.size || '';
                    this.selectedColor = detail.color || '';
                },
                maybeCaptureLead() {
                    const phone = this.customerPhone.trim();
                    if (this.preview || this.leadSentFor === phone || !/^(?:\+?88)?01[3-9]\d{8}$/.test(phone)) {
                        return;
                    }
                    this.leadSentFor = phone;
                    const token = window.getXsrfToken ? window.getXsrfToken() : '';
                    const metaToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-XSRF-TOKEN': token };
                    if (metaToken && metaToken !== '__CSRF_TOKEN__') {
                        headers['X-CSRF-TOKEN'] = metaToken;
                    }
                    fetch('/capture-lead', {
                        method: 'POST',
                        headers,
                        body: JSON.stringify({
                            funnel_page_id: this.funnelPageId,
                            name: this.customerName,
                            phone,
                            address: this.customerAddress,
                            cart: {
                                bundle_index: this.selectedIndex,
                                bundle: this.activeBundle,
                                delivery_zone: this.deliveryZone,
                                size: this.selectedSize,
                                color: this.selectedColor,
                                total: this.totalAmount,
                            },
                        }),
                    }).catch(() => {});
                },
                handleSubmit(event) {
                    if (this.preview) {
                        event.preventDefault();
                        const variantList = [this.selectedSize, this.selectedColor].filter(Boolean);
                        const variantText = variantList.length ? ' (' + variantList.join(' / ') + ')' : '';
                        this.orderMessage = 'ডেমো অর্ডার প্রিভিউ: ' + (this.activeBundle?.label || 'প্যাক') + variantText + ' — মোট ৳' + this.totalAmount.toLocaleString() + ' (লাইভ স্টোরে এখান থেকেই অর্ডার সেভ হবে!)';
                        return;
                    }
                    if (window.syncCsrfTokenInputs) {
                        window.syncCsrfTokenInputs();
                    }
                },
            }));
        });
    </script>
    @stack('scripts')
</body>
</html>
