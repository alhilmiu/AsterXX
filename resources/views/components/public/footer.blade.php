@php
    $companyName = \App\Models\SiteSetting::get('company_name', 'AsterX Solution');
    $companyTagline = \App\Models\SiteSetting::get('company_tagline', 'Truly Made for You.');
    $companyDescription = \App\Models\SiteSetting::get(
        'company_description',
        'Partner teknologi dan digital agency profesional yang merancang website, sistem web, dan solusi digital presisi untuk pertumbuhan bisnis Anda.'
    );
    $logo = \App\Models\SiteSetting::get('logo_light');

    $email = \App\Models\SiteSetting::get('company_email');
    $phone = \App\Models\SiteSetting::get('company_phone');
    $wa = \App\Models\SiteSetting::get('whatsapp_number');
    $address = \App\Models\SiteSetting::get('company_address');
    $city = \App\Models\SiteSetting::get('company_city');

    $socials = array_filter([
        'Instagram' => [
            'url' => \App\Models\SiteSetting::get('social_instagram'),
            'path' => 'M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z',
        ],
        'LinkedIn' => [
            'url' => \App\Models\SiteSetting::get('social_linkedin'),
            'path' => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
        ],
        'Facebook' => [
            'url' => \App\Models\SiteSetting::get('social_facebook'),
            'path' => 'M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z',
        ],
        'X / Twitter' => [
            'url' => \App\Models\SiteSetting::get('social_twitter'),
            'path' => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z',
        ],
        'YouTube' => [
            'url' => \App\Models\SiteSetting::get('social_youtube'),
            'path' => 'M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z',
        ],
        'TikTok' => [
            'url' => \App\Models\SiteSetting::get('social_tiktok'),
            'path' => 'M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z',
        ],
    ], fn ($item) => !empty($item['url']));

    $footerServices = \App\Models\Service::published()
        ->orderBy('sort_order')
        ->take(5)
        ->get(['name', 'slug']);
@endphp

<footer class="relative bg-navy-900 border-t border-white/10">
    {{-- Subtle top accent hairline --}}
    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-blue-500/40 to-transparent" aria-hidden="true"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8">

            {{-- Kolom 1: Brand Identity --}}
            <div class="sm:col-span-2 lg:col-span-4 space-y-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 rounded-lg">
                    @if($logo)
                        <img src="{{ asset('storage/' . $logo) }}" alt="{{ $companyName }}" width="129" height="36" loading="lazy" decoding="async" class="h-9 w-auto object-contain">
                    @else
                        <img src="{{ asset('images/logo-asterx-nav.png') }}" alt="{{ $companyName }}" width="129" height="36" loading="lazy" decoding="async" class="h-9 w-auto object-contain">
                    @endif
                </a>

                <p class="text-xs font-semibold uppercase tracking-widest text-blue-300">
                    {{ $companyTagline }}
                </p>

                <p class="text-slate-300 text-sm leading-relaxed max-w-sm">
                    {{ $companyDescription }}
                </p>
            </div>

            {{-- Kolom 2: Quick Links --}}
            <div class="lg:col-span-2">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-white mb-4">Quick Links</h2>
                <nav aria-label="Navigasi Footer">
                    <ul class="space-y-2.5">
                        <li>
                            <a href="{{ route('home') }}" class="inline-block text-sm text-slate-300 hover:text-blue-300 transition-colors duration-200">
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('about') }}" class="inline-block text-sm text-slate-300 hover:text-blue-300 transition-colors duration-200">
                                About Us
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('services.index') }}" class="inline-block text-sm text-slate-300 hover:text-blue-300 transition-colors duration-200">
                                Services
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('portfolio.index') }}" class="inline-block text-sm text-slate-300 hover:text-blue-300 transition-colors duration-200">
                                Portfolio
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('blog.index') }}" class="inline-block text-sm text-slate-300 hover:text-blue-300 transition-colors duration-200">
                                Blog
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('contact') }}" class="inline-block text-sm text-slate-300 hover:text-blue-300 transition-colors duration-200">
                                Contact
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            {{-- Kolom 3: Our Services --}}
            <div class="lg:col-span-3">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-white mb-4">Our Services</h2>
                <nav aria-label="Layanan Kami">
                    <ul class="space-y-2.5">
                        @foreach($footerServices as $svc)
                            <li>
                                <a href="{{ route('services.show', $svc->slug) }}" class="inline-block text-sm text-slate-300 hover:text-blue-300 transition-colors duration-200">
                                    {{ $svc->name }}
                                </a>
                            </li>
                        @endforeach
                        <li>
                            <a href="{{ route('pricing') }}" class="inline-block text-sm text-slate-300 hover:text-blue-300 transition-colors duration-200">
                                Paket &amp; Harga
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-blue-300 hover:text-blue-200 transition-colors duration-200">
                                Semua Layanan
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            {{-- Kolom 4: Contact & Social Media --}}
            <div class="lg:col-span-3 space-y-5">
                <div>
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-white mb-4">Contact &amp; Social</h2>
                    <ul class="space-y-3">
                        @if($email)
                            <li>
                                <a href="mailto:{{ $email }}" class="inline-flex items-start gap-2.5 text-sm text-slate-300 hover:text-blue-300 transition-colors duration-200 break-all">
                                    <svg class="w-4 h-4 mt-0.5 text-blue-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span>{{ $email }}</span>
                                </a>
                            </li>
                        @endif

                        @if($wa)
                            <li>
                                <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-start gap-2.5 text-sm text-slate-300 hover:text-blue-300 transition-colors duration-200">
                                    <svg class="w-4 h-4 mt-0.5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <span>WhatsApp: +{{ ltrim($wa, '+') }}</span>
                                </a>
                            </li>
                        @elseif($phone)
                            <li>
                                <a href="tel:{{ $phone }}" class="inline-flex items-start gap-2.5 text-sm text-slate-300 hover:text-blue-300 transition-colors duration-200">
                                    <svg class="w-4 h-4 mt-0.5 text-blue-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <span>{{ $phone }}</span>
                                </a>
                            </li>
                        @endif

                        @if($address || $city)
                            <li>
                                <div class="flex items-start gap-2.5 text-sm text-slate-300">
                                    <svg class="w-4 h-4 mt-0.5 text-blue-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span>{{ implode(', ', array_filter([$address, $city])) }}</span>
                                </div>
                            </li>
                        @endif

                        @if(!$email && !$wa && !$phone && !$address && !$city)
                            <li>
                                <p class="text-sm text-slate-300 leading-relaxed mb-3">
                                    Siap mendiskusikan kebutuhan sistem digital dan website bisnis Anda?
                                </p>
                                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600/20 hover:bg-blue-600 text-blue-200 hover:text-white border border-blue-500/30 text-sm font-medium transition-colors duration-200">
                                    Konsultasi Sekarang
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>

                @if(count($socials) > 0)
                    <div class="pt-1">
                        <p class="text-xs font-medium text-slate-400 mb-3">Ikuti Kami</p>
                        <div class="flex flex-wrap items-center gap-2.5">
                            @foreach($socials as $label => $social)
                                <a href="{{ $social['url'] }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="{{ $label }} {{ $companyName }}"
                                   class="w-9 h-9 rounded-lg bg-white/5 border border-white/10 hover:bg-blue-600 hover:border-blue-500 text-slate-300 hover:text-white flex items-center justify-center transition-colors duration-200">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="{{ $social['path'] }}"/>
                                    </svg>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

        </div>

        {{-- Bottom Bar --}}
        <div class="mt-12 pt-8 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-slate-400 text-sm text-center sm:text-left">
                &copy; {{ date('Y') }} {{ $companyName }}. All Rights Reserved.
            </p>
            <nav aria-label="Tautan Legal" class="flex items-center gap-6">
                <a href="{{ route('privacy-policy') }}" class="text-slate-300 hover:text-white text-sm transition-colors duration-200">
                    Privacy Policy
                </a>
                <a href="{{ route('terms') }}" class="text-slate-300 hover:text-white text-sm transition-colors duration-200">
                    Terms &amp; Conditions
                </a>
            </nav>
        </div>
    </div>
</footer>
