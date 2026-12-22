<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO Meta --}}
    @php
        $defaultMetaDesc = \App\Models\SiteSetting::get(
            'seo_meta_description',
            'AsterX Solution adalah digital agency profesional yang membangun website, sistem informasi, dan aplikasi web berkualitas tinggi untuk pertumbuhan bisnis Anda.'
        );
        $companyName = \App\Models\SiteSetting::get('company_name', 'AsterX Solution');
        $logo = \App\Models\SiteSetting::get('logo_light');
        $favicon = \App\Models\SiteSetting::get('favicon');
    @endphp
    <title>@yield('title', config('app.name', 'AsterX Solution')) — Truly Made for You.</title>
    <meta name="description" content="@yield('meta_description', $defaultMetaDesc)">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('og_title', $companyName . ' — Truly Made for You.')">
    <meta property="og:description" content="@yield('og_description', $defaultMetaDesc)">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/logo-asterx.png') }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', $companyName . ' — Truly Made for You.')">
    <meta name="twitter:description" content="@yield('og_description', $defaultMetaDesc)">

    {{-- Favicon --}}
    @if($favicon)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $favicon) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('soft09/favicon.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('soft09/favicon.png') }}">
    @endif

    {{-- Vite Assets (Lightweight Public JS Bundle) --}}
    @vite(['resources/css/app.css', 'resources/js/public.js'])

    <link rel="stylesheet" href="{{ asset('soft09/site.css') }}">
    @stack('head')
</head>
<body class="bg-navy-950 text-gray-100 font-sans relative">
    {{-- Scroll Sentinel for IntersectionObserver (avoids scroll event forced reflow) --}}
    <div id="scroll-sentinel" class="absolute top-0 left-0 h-12 w-px pointer-events-none" aria-hidden="true"></div>

    {{-- ═══════════════ NAVBAR ═══════════════ --}}
    <header id="site-header">
        <div class="ax-bar">
            <a href="{{ route('home') }}" class="ax-brand">
                <img src="{{ asset('soft09/logo.png') }}" width="146" height="41" alt="{{ $companyName }}">
            </a>
            <nav class="ax-links" aria-label="Utama">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('services.index') }}">Layanan</a>
                <a href="{{ route('pricing') }}">Harga</a>
                <a href="{{ route('portfolio.index') }}">Portofolio</a>
                <a href="{{ route('blog.index') }}">Blog</a>
                <a href="{{ route('about') }}">Tentang</a>
            </nav>
            <a class="ax-pill" href="{{ route('contact') }}">Hubungi kami <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 17 17 3M3 3h14v14"/></svg></a>
            <button type="button" id="mobile-menu-toggle" aria-label="Menu navigasi" aria-expanded="false" aria-controls="mobile-menu">
                <svg width="28" height="28" viewBox="0 0 28 28" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path id="menu-icon-open" d="M1 10H27M1 18H27"/>
                    <path id="menu-icon-close" class="hidden" d="M4 4L24 24M4 24L24 4"/>
                </svg>
            </button>
        </div>
        <nav id="mobile-menu" class="hidden" aria-label="Navigasi seluler">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('services.index') }}">Layanan</a>
            <a href="{{ route('pricing') }}">Harga</a>
            <a href="{{ route('portfolio.index') }}">Portofolio</a>
            <a href="{{ route('blog.index') }}">Blog</a>
            <a href="{{ route('about') }}">Tentang</a>
            <a href="{{ route('contact') }}">Hubungi kami ↗</a>
        </nav>
    </header>

    {{-- ═══════════════ MAIN CONTENT ═══════════════ --}}
    <main>
        @yield('content')
    </main>

    {{-- ═══════════════ FOOTER ═══════════════ --}}
    <x-public.footer />

    {{-- WhatsApp Float Button --}}
    @php $wa = \App\Models\SiteSetting::get('whatsapp_number') @endphp
    @if($wa)
    <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener noreferrer"
       class="fixed bottom-6 right-6 z-40 w-14 h-14 bg-green-600 hover:bg-green-700 rounded-full shadow-lg flex items-center justify-center transition-transform duration-300 hover:scale-110 group"
       aria-label="Chat via WhatsApp">
        <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>
    @endif

    @stack('scripts')
</body>
</html>
