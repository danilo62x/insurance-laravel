{{-- Shared <head> contents + window.IN bootstrap for all layouts. --}}
<meta charset="UTF-8" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest" />
<meta name="theme-color" content="#465fff" />
<title>{{ isset($pageTitle) && $pageTitle ? $pageTitle . ' — ' : '' }}Seguros — Apólices &amp; Sinistros</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<script>
    // Canonical mock data shared with the Alpine stores (mirrors insurance/react src/data + stores).
    window.IN = {
        products: @json(\App\Support\InData::products()),
        policies: @json(\App\Support\InData::policies()),
        quotes: @json(\App\Support\InData::quotes()),
        claims: @json(\App\Support\InData::claims()),
        clients: @json(\App\Support\InData::clients()),
        payments: @json(\App\Support\InData::payments()),
        premiumSeries: @json(\App\Support\InData::premiumSeries()),
        user: @json(session('user')),
    };
</script>
@stack('head')
