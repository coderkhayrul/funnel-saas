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
</head>
<body class="d-flex flex-column min-vh-100" style="background-color: var(--tpl-bg, #ffffff);">
    <main class="flex-grow-1">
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
    </script>
    @stack('scripts')
</body>
</html>
