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

    {{-- Non-render-blocking Google Fonts (Inter) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    </noscript>

    {{-- Favicon --}}
    @if($favicon)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $favicon) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('images/icon-asterx-sm.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/favicon-asterx.png') }}">
    @endif

    {{-- Vite Assets (Lightweight Public JS Bundle) --}}
    @vite(['resources/css/app.css', 'resources/js/public.js'])

    @stack('head')
</head>
<body class="bg-navy-950 text-gray-100 font-sans relative">
    {{-- Scroll Sentinel for IntersectionObserver (avoids scroll event forced reflow) --}}
    <div id="scroll-sentinel" class="absolute top-0 left-0 h-12 w-px pointer-events-none" aria-hidden="true"></div>

    {{-- ═══════════════ NAVBAR ═══════════════ --}}
    <header id="site-header" class="fixed top-0 left-0 right-0 z-50 transition-colors duration-300 bg-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0" aria-label="{{ $companyName }} Home">
                    @if($logo)
                        <img src="{{ asset('storage/' . $logo) }}" alt="{{ $companyName }}" width="143" height="40" fetchpriority="high" decoding="async" class="h-8 md:h-10 w-auto object-contain">
                    @else
                        <img src="{{ asset('images/logo-asterx-nav.png') }}" alt="{{ $companyName }}" width="143" height="40" fetchpriority="high" decoding="async" class="h-8 md:h-10 w-auto object-contain">
                    @endif
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi Utama">
                    <a href="{{ route('home') }}" class="nav-link px-4 py-2 rounded-lg {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('services.index') }}" class="nav-link px-4 py-2 rounded-lg {{ request()->routeIs('services.*') ? 'active' : '' }}">Layanan</a>
                    <a href="{{ route('pricing') }}" class="nav-link px-4 py-2 rounded-lg {{ request()->routeIs('pricing') ? 'active' : '' }}">Harga</a>
                    <a href="{{ route('portfolio.index') }}" class="nav-link px-4 py-2 rounded-lg {{ request()->routeIs('portfolio.*') ? 'active' : '' }}">Portfolio</a>
                    <a href="{{ route('blog.index') }}" class="nav-link px-4 py-2 rounded-lg {{ request()->routeIs('blog.*') ? 'active' : '' }}">Blog</a>
                    <a href="{{ route('about') }}" class="nav-link px-4 py-2 rounded-lg {{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a>
                </nav>

                {{-- CTA Button --}}
                <div class="hidden md:flex items-center gap-4">
                    <a href="{{ route('contact') }}" class="btn-primary text-sm py-2.5 px-5">
                        Konsultasi Gratis
                    </a>
                </div>

                {{-- Mobile Menu Toggle --}}
                <button type="button"
                        id="mobile-menu-toggle"
                        aria-controls="mobile-menu"
                        aria-expanded="false"
                        class="md:hidden p-2 rounded-lg text-gray-300 hover:text-white hover:bg-white/10 transition-colors"
                        aria-label="Toggle Menu">
                    <svg id="menu-icon-open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="menu-icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>

            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden bg-navy-900/98 backdrop-blur-md border-t border-white/10">
            <nav class="max-w-7xl mx-auto px-4 py-4 flex flex-col gap-1" aria-label="Navigasi Mobile">
                <a href="{{ route('home') }}" class="nav-link px-4 py-3 rounded-lg block">Home</a>
                <a href="{{ route('services.index') }}" class="nav-link px-4 py-3 rounded-lg block">Layanan</a>
                <a href="{{ route('pricing') }}" class="nav-link px-4 py-3 rounded-lg block">Harga</a>
                <a href="{{ route('portfolio.index') }}" class="nav-link px-4 py-3 rounded-lg block">Portfolio</a>
                <a href="{{ route('blog.index') }}" class="nav-link px-4 py-3 rounded-lg block">Blog</a>
                <a href="{{ route('about') }}" class="nav-link px-4 py-3 rounded-lg block">Tentang</a>
                <div class="pt-3 border-t border-white/10">
                    <a href="{{ route('contact') }}" class="btn-primary w-full text-sm">
                        Konsultasi Gratis
                    </a>
                </div>
            </nav>
        </div>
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
