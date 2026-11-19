@extends('layouts.public')

@section('title', 'AsterX Solution — Truly Made for You.')
@section('meta_description', 'AsterX Solution adalah digital agency profesional yang merancang website korporasi, sistem informasi kustom, dan aplikasi web modern berstandar enterprise.')

@section('content')
<div class="space-y-24 md:space-y-32">
    <!-- 1. HERO SECTION (Two-Column Layout) -->
    <section class="relative pt-28 pb-16 md:pt-36 md:pb-24 overflow-hidden">
        <!-- Radial Glow Background -->
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-blue-600/20 via-navy-950 to-navy-950 -z-10"></div>
        <div class="absolute top-20 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-3xl -z-10 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">
                <!-- Left Column: Copywriting & CTAs -->
                <div class="lg:col-span-7 space-y-6 text-left">
                    <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full bg-blue-500/10 border border-blue-500/25 text-blue-300 text-xs font-semibold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                        AsterX Solution &bull; Truly Made for You
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-[1.12]">
                        Bangun Website Berkualitas Tinggi, <span class="bg-gradient-to-r from-cyan-300 via-blue-400 to-indigo-300 bg-clip-text text-transparent">Tumbuh Lebih Cepat Bersama Teknologi.</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-300 max-w-2xl leading-relaxed">
                        Kami merancang dan mengembangkan website korporasi, sistem informasi kustom, serta aplikasi web modern berstandar enterprise yang cepat, aman, dan dirancang khusus untuk mengakselerasi pertumbuhan bisnis Anda.
                    </p>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-2">
                        <a href="{{ route('contact') }}" class="btn-primary text-base py-3.5 px-8 shadow-lg shadow-blue-600/30 justify-center">
                            Konsultasi Gratis Sekarang
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="{{ route('portfolio.index') }}" class="btn-secondary text-base py-3.5 px-8 bg-slate-900/80 hover:bg-slate-800 text-white border-slate-700 justify-center">
                            Lihat Portofolio Kami
                        </a>
                    </div>

                    <!-- Key Highlights Pill Bar -->
                    <div class="pt-6 border-t border-slate-800/80 grid grid-cols-3 gap-4 max-w-lg">
                        <div>
                            <p class="text-xs font-semibold text-blue-300 uppercase tracking-wider">Arsitektur</p>
                            <p class="text-sm font-bold text-white mt-0.5">Clean &amp; Scalable</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-cyan-300 uppercase tracking-wider">Performa</p>
                            <p class="text-sm font-bold text-white mt-0.5">SEO &amp; Speed Ready</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-indigo-300 uppercase tracking-wider">Keamanan</p>
                            <p class="text-sm font-bold text-white mt-0.5">Standar Enterprise</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Browser & System Architecture Mockup Visual -->
                <div class="lg:col-span-5">
                    <div class="relative rounded-3xl bg-slate-900/90 border border-slate-700/70 shadow-2xl shadow-blue-950/50 overflow-hidden backdrop-blur-xl">
                        <!-- Browser Window Top Bar -->
                        <div class="px-4 py-3 bg-slate-950/90 border-b border-slate-800 flex items-center justify-between">
                            <div class="flex items-center gap-2" aria-hidden="true">
                                <span class="w-3 h-3 rounded-full bg-rose-500/80"></span>
                                <span class="w-3 h-3 rounded-full bg-amber-500/80"></span>
                                <span class="w-3 h-3 rounded-full bg-emerald-500/80"></span>
                            </div>
                            <div class="px-3 py-1 rounded-md bg-slate-900 border border-slate-800 text-[11px] text-slate-300 font-mono flex items-center gap-1.5">
                                <svg class="w-3 h-3 text-emerald-400" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                                asterx.solution/enterprise-system
                            </div>
                            <img src="{{ asset('images/icon-asterx-sm.png') }}" alt="" width="16" height="16" fetchpriority="high" decoding="async" class="w-4 h-4 object-contain">
                        </div>

                        <!-- Mockup Content Body -->
                        <div class="p-6 space-y-5">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-blue-600/15 border border-blue-500/30 flex items-center justify-center">
                                        <img src="{{ asset('images/icon-asterx-sm.png') }}" alt="AsterX Architecture" width="24" height="24" fetchpriority="high" decoding="async" class="w-6 h-6 object-contain">
                                    </div>
                                    <div>
                                        <p class="text-xs text-slate-400">System Architecture</p>
                                        <p class="text-sm font-bold text-white">Full-Stack Web Platform</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/10 text-emerald-300 border border-emerald-500/20">
                                    Production Ready
                                </span>
                            </div>

                            <!-- Simulated Metric / Feature Cards -->
                            <div class="grid grid-cols-2 gap-3">
                                <div class="p-4 rounded-2xl bg-slate-950/70 border border-slate-800/90 space-y-1.5">
                                    <span class="text-[11px] text-slate-400 uppercase tracking-wider">UI/UX Design</span>
                                    <p class="text-sm font-bold text-white">Modern &amp; Responsif</p>
                                    <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                                        <div class="bg-gradient-to-r from-cyan-400 to-blue-500 h-full w-11/12 rounded-full"></div>
                                    </div>
                                </div>
                                <div class="p-4 rounded-2xl bg-slate-950/70 border border-slate-800/90 space-y-1.5">
                                    <span class="text-[11px] text-slate-400 uppercase tracking-wider">Code Quality</span>
                                    <p class="text-sm font-bold text-white">Modular &amp; Teruji</p>
                                    <div class="w-full bg-slate-800 h-1.5 rounded-full overflow-hidden">
                                        <div class="bg-gradient-to-r from-blue-500 to-indigo-500 h-full w-full rounded-full"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Code / Workflow preview block -->
                            <div class="p-4 rounded-2xl bg-slate-950/90 border border-slate-800 font-mono text-xs space-y-2">
                                <div class="flex items-center justify-between text-slate-400 text-[11px] pb-1 border-b border-slate-800/80">
                                    <span>Deployment Pipeline</span>
                                    <span class="text-blue-300">Active</span>
                                </div>
                                <div class="flex items-center gap-2 text-slate-300">
                                    <span class="text-emerald-400">&#10003;</span> UI/UX Wireframe &amp; Design System
                                </div>
                                <div class="flex items-center gap-2 text-slate-300">
                                    <span class="text-emerald-400">&#10003;</span> Backend Architecture &amp; Database
                                </div>
                                <div class="flex items-center gap-2 text-slate-300">
                                    <span class="text-emerald-400">&#10003;</span> Security Hardening &amp; SEO Audit
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. TRUST INDICATORS & VALUE PROPOSITIONS -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="sr-only">Keunggulan Teknologi &amp; Layanan AsterX Solution</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 p-8 rounded-3xl bg-slate-900/60 border border-slate-800/80 backdrop-blur-sm">
            <div class="flex items-start gap-4">
                <div class="p-3.5 rounded-2xl bg-blue-500/10 border border-blue-500/20 text-blue-300 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-white text-base">Arsitektur Berstandar Tinggi</h3>
                    <p class="text-slate-300 text-sm mt-1 leading-relaxed">Dibangun dengan fondasi clean-code modern yang cepat, terstruktur, dan mudah dikembangkan seiring pertumbuhan bisnis.</p>
                </div>
            </div>

            <div class="flex items-start gap-4">
                <div class="p-3.5 rounded-2xl bg-indigo-500/10 border border-indigo-500/20 text-indigo-300 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-white text-base">Keamanan &amp; Performa Optimal</h3>
                    <p class="text-slate-300 text-sm mt-1 leading-relaxed">Perlindungan data berlapis, proteksi kerentanan web, serta optimasi aset untuk kecepatan akses maksimal.</p>
                </div>
            </div>

            <div class="flex items-start gap-4">
                <div class="p-3.5 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-white text-base">Manajemen Proyek Transparan</h3>
                    <p class="text-slate-300 text-sm mt-1 leading-relaxed">Alur pengerjaan terukur dari tahap konsultasi, perancangan, hingga serah terima dan dukungan purna jual.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. SERVICES OVERVIEW -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12" style="content-visibility: auto; contain-intrinsic-size: auto 500px;">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-2">
                <span class="text-xs font-semibold text-blue-300 uppercase tracking-wider">Layanan Unggulan</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white">Solusi Digital Komprehensif</h2>
                <p class="text-sm text-slate-300 max-w-xl">Dirancang khusus untuk memenuhi kebutuhan skala korporasi maupun bisnis berkembang.</p>
            </div>
            <a href="{{ route('services.index') }}" class="text-sm font-semibold text-blue-300 hover:text-blue-200 flex items-center gap-1.5 shrink-0">
                Eksplor Semua Layanan &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($services as $srv)
                <div class="p-8 rounded-3xl bg-slate-900/60 border border-slate-800 hover:border-blue-500/40 transition-colors duration-300 space-y-6 flex flex-col justify-between group">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-blue-600/10 border border-blue-500/25 flex items-center justify-center group-hover:scale-105 transition-transform">
                            <img src="{{ asset('images/icon-asterx-sm.png') }}" alt="" width="24" height="24" loading="lazy" decoding="async" class="w-6 h-6 object-contain">
                        </div>
                        <h3 class="text-xl font-bold text-white group-hover:text-blue-300 transition-colors">{{ $srv->name }}</h3>
                        <p class="text-sm text-slate-300 leading-relaxed">{{ $srv->short_description ?? 'Layanan pembuatan solusi digital berkualitas tinggi dari AsterX Solution.' }}</p>
                    </div>

                    <div class="pt-4 border-t border-slate-800/80">
                        <a href="{{ route('services.show', $srv->slug) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-300 hover:text-blue-200">
                            Pelajari Selengkapnya
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 rounded-3xl bg-slate-900/40 border border-slate-800 text-slate-300 text-sm">
                    Daftar layanan sedang diperbarui oleh tim kami. Silakan hubungi kami untuk konsultasi langsung.
                </div>
            @endforelse
        </div>
    </section>

    <!-- 4. 6-STEP WORK PROCESS -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12" style="content-visibility: auto; contain-intrinsic-size: auto 500px;">
        <div class="text-center max-w-2xl mx-auto space-y-3">
            <span class="text-xs font-semibold text-blue-300 uppercase tracking-wider">Metodologi Pengerjaan</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white">6 Tahap Alur Kerja Terstruktur</h2>
            <p class="text-sm text-slate-300">Pendekatan sistematis untuk memastikan setiap proyek selesai tepat waktu dengan kualitas rekayasa terbaik.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @php
                $steps = [
                    ['num' => '01', 'title' => 'Konsultasi', 'desc' => 'Diskusi mendalam mengenai tujuan bisnis, target audiens, serta ruang lingkup solusi digital yang dibutuhkan.'],
                    ['num' => '02', 'title' => 'Analisis Kebutuhan', 'desc' => 'Pemetaan spesifikasi fungsional, alur pengguna, dan pemilihan arsitektur teknologi yang paling efisien.'],
                    ['num' => '03', 'title' => 'Perencanaan & UI/UX', 'desc' => 'Penyusunan wireframe, desain antarmuka modern, serta kesepakatan timeline dan milestone proyek.'],
                    ['num' => '04', 'title' => 'Development', 'desc' => 'Implementasi kode frontend dan backend berstandar industri yang bersih, aman, dan teroptimasi.'],
                    ['num' => '05', 'title' => 'Testing & QA', 'desc' => 'Pengujian menyeluruh mencakup fungsi fitur, responsivitas layar, performa kecepatan, dan keamanan sistem.'],
                    ['num' => '06', 'title' => 'Launching & Support', 'desc' => 'Deploy ke server produksi, pelatihan penggunaan CMS/panel admin, serta pendampingan teknis berkelanjutan.'],
                ];
            @endphp
            @foreach($steps as $step)
                <div class="p-7 rounded-3xl bg-slate-900/50 border border-slate-800 hover:border-slate-700 transition-colors space-y-3 relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-2xl font-extrabold bg-gradient-to-r from-cyan-300 to-blue-400 bg-clip-text text-transparent">{{ $step['num'] }}</span>
                        <span class="w-8 h-px bg-slate-800"></span>
                    </div>
                    <h3 class="font-bold text-white text-lg">{{ $step['title'] }}</h3>
                    <p class="text-sm text-slate-300 leading-relaxed">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 5. FEATURED PORTFOLIO -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12" style="content-visibility: auto; contain-intrinsic-size: auto 500px;">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="space-y-2">
                <span class="text-xs font-semibold text-blue-300 uppercase tracking-wider">Karya Kami</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white">Portofolio Pilihan</h2>
                <p class="text-sm text-slate-300">Berbagai solusi web dan sistem aplikasi yang telah kami rancang.</p>
            </div>
            <a href="{{ route('portfolio.index') }}" class="text-sm font-semibold text-blue-300 hover:text-blue-200 flex items-center gap-1.5 shrink-0">
                Lihat Semua Portofolio &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($portfolios as $port)
                <div class="rounded-3xl bg-slate-900/60 border border-slate-800 overflow-hidden hover:border-blue-500/40 transition-colors flex flex-col justify-between group">
                    <div class="p-7 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 text-xs text-blue-300 font-semibold">{{ $port->category ?? 'Web Development' }}</span>
                            @if($port->project_year)
                                <span class="text-xs text-slate-400 font-mono">{{ $port->project_year }}</span>
                            @endif
                        </div>
                        <h3 class="text-xl font-bold text-white group-hover:text-blue-300 transition-colors">{{ $port->title }}</h3>
                        <p class="text-sm text-slate-300 leading-relaxed">{{ $port->summary ?? 'Proyek digital profesional yang dirancang dengan fokus pada kemudahan pengguna dan kecepatan sistem.' }}</p>
                    </div>

                    <div class="px-7 py-4 bg-slate-950/40 border-t border-slate-800/60 flex items-center justify-between">
                        <span class="text-xs text-slate-400">{{ $port->client_label ?? 'Klien AsterX' }}</span>
                        <a href="{{ route('portfolio.show', $port->slug) }}" class="text-xs font-semibold text-blue-300 hover:text-blue-200 flex items-center gap-1">
                            Studi Kasus &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12 rounded-3xl bg-slate-900/40 border border-slate-800 text-slate-300 text-sm">
                    Portofolio proyek terbaru sedang dalam proses publikasi.
                </div>
            @endforelse
        </div>
    </section>

    <!-- 6. TESTIMONIALS -->
    @if(!$testimonials->isEmpty())
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12" style="content-visibility: auto; contain-intrinsic-size: auto 500px;">
        <div class="text-center max-w-2xl mx-auto space-y-3">
            <span class="text-xs font-semibold text-blue-300 uppercase tracking-wider">Testimonial Klien</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white">Kepercayaan Mitra Bisnis</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($testimonials as $t)
                <div class="p-7 rounded-3xl bg-slate-900/60 border border-slate-800 space-y-5 flex flex-col">
                    <div class="flex gap-1" role="img" aria-label="Rating {{ $t->rating ?? 5 }} dari 5">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= ($t->rating ?? 5) ? 'text-amber-400' : 'text-slate-700' }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>

                    <p class="text-sm text-slate-200 leading-relaxed flex-1 italic">"{{ $t->quote }}"</p>

                    <div class="flex items-center gap-3 pt-4 border-t border-slate-800">
                        <div class="w-10 h-10 rounded-full bg-blue-600/20 text-blue-300 border border-blue-500/30 flex items-center justify-center font-bold text-sm shrink-0">
                            {{ substr($t->client_display_name, 0, 1) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white">{{ $t->client_display_name }}</p>
                            <p class="text-xs text-slate-400">{{ implode(', ', array_filter([$t->role, $t->company])) }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- 7. FAQ SECTION (Lightweight Vanilla JS Accordion UI) -->
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10" style="content-visibility: auto; contain-intrinsic-size: auto 500px;">
        <div class="text-center space-y-3">
            <span class="text-xs font-semibold text-blue-300 uppercase tracking-wider">Pertanyaan Umum</span>
            <h2 class="text-3xl font-extrabold text-white">Frequently Asked Questions</h2>
        </div>

        <div class="space-y-3">
            @forelse($faqs as $idx => $faq)
                <div data-faq-item class="rounded-2xl bg-slate-900/60 border border-slate-800 overflow-hidden transition-colors {{ $idx === 0 ? 'border-blue-500/40 bg-slate-900/90' : '' }}">
                    <button type="button"
                            data-faq-toggle
                            aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                            aria-controls="faq-panel-{{ $idx }}"
                            class="w-full px-6 py-5 text-left flex items-center justify-between gap-4">
                        <span class="font-bold text-white text-base">{{ $faq->question }}</span>
                        <svg data-faq-icon class="w-5 h-5 text-blue-300 shrink-0 transition-transform duration-200 {{ $idx === 0 ? 'rotate-180' : '' }}"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="faq-panel-{{ $idx }}" class="{{ $idx === 0 ? '' : 'hidden' }} px-6 pb-5 text-sm text-slate-300 leading-relaxed whitespace-pre-line border-t border-slate-800/60 pt-4">
                        {{ $faq->answer }}
                    </div>
                </div>
            @empty
                <div data-faq-item class="rounded-2xl bg-slate-900/60 border border-blue-500/40 bg-slate-900/90 overflow-hidden">
                    <button type="button" data-faq-toggle aria-expanded="true" aria-controls="faq-panel-0" class="w-full px-6 py-5 text-left flex items-center justify-between gap-4">
                        <span class="font-bold text-white text-base">Berapa lama proses pengerjaan website di AsterX Solution?</span>
                        <svg data-faq-icon class="w-5 h-5 text-blue-300 shrink-0 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div id="faq-panel-0" class="px-6 pb-5 text-sm text-slate-300 leading-relaxed border-t border-slate-800/60 pt-4">
                        Waktu pengerjaan umumnya berkisar antara 2 hingga 6 minggu tergantung kompleksitas kebutuhan dan kelengkapan materi dari klien.
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <!-- 8. CALL TO ACTION (CTA) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16" style="content-visibility: auto; contain-intrinsic-size: auto 400px;">
        <div class="relative rounded-3xl bg-gradient-to-r from-blue-900/70 via-indigo-900/60 to-slate-900 border border-blue-500/30 p-10 sm:p-16 text-center space-y-6 overflow-hidden">
            <div class="max-w-2xl mx-auto space-y-4">
                <span class="inline-block px-3.5 py-1 rounded-full bg-blue-500/20 text-blue-200 text-xs font-semibold uppercase tracking-wider">Mulai Langkah Digital Anda</span>
                <h2 class="text-3xl sm:text-5xl font-extrabold text-white leading-tight">Siap Mengembangkan Bisnis Anda Bersama AsterX?</h2>
                <p class="text-slate-200 text-base leading-relaxed">
                    Diskusikan kebutuhan website atau sistem aplikasi Anda bersama tim kami dan dapatkan solusi terbaik yang dirancang khusus untuk bisnis Anda.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-2">
                <a href="{{ route('contact') }}" class="btn-primary text-base py-3.5 px-8 shadow-xl shadow-blue-500/25">
                    Hubungi Tim Kami Sekarang
                </a>
                <a href="{{ route('pricing') }}" class="btn-secondary text-base py-3.5 px-8 bg-slate-950/60 hover:bg-slate-900 text-white border-slate-700">
                    Lihat Estimasi Paket Harga
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
