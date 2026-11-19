@extends('layouts.public')

@section('title', 'Layanan Solusi Digital — AsterX Solution')
@section('meta_description', 'Jelajahi portofolio layanan pengembangan website, web application, custom ERP/CRM, dan solusi transformasi digital dari AsterX Solution.')

@section('content')
<div class="space-y-24 py-12 md:py-20">
    <!-- Header Hero -->
    <section class="relative pt-16 pb-12 overflow-hidden text-center">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-blue-900/20 via-navy-950 to-navy-950 -z-10"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-semibold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                Enterprise Grade Engineering
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                Layanan Pengembangan Digital <span class="bg-gradient-to-r from-blue-400 to-indigo-300 bg-clip-text text-transparent">Presisi & Berstandar Tinggi</span>
            </h1>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto leading-relaxed">
                Dari landing page berkonversi tinggi hingga sistem web enterprise kompleks, kami merancang setiap detail kode sesuai kebutuhan spesifik bisnis Anda.
            </p>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($services as $index => $srv)
                <div class="flex flex-col justify-between p-8 rounded-2xl bg-slate-900/60 border border-slate-800/80 hover:border-blue-500/40 hover:bg-slate-900/90 transition-all duration-300 group shadow-lg shadow-black/20">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div class="w-14 h-14 rounded-xl bg-blue-600/10 border border-blue-500/20 text-blue-400 flex items-center justify-center font-bold text-lg group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                                0{{ $index + 1 }}
                            </div>
                            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-800 text-slate-300 border border-slate-700">
                                {{ $srv->packages->count() }} Paket Tersedia
                            </span>
                        </div>

                        <div class="space-y-2">
                            <h2 class="text-2xl font-bold text-white group-hover:text-blue-400 transition-colors">
                                <a href="{{ route('services.show', $srv->slug) }}">
                                    {{ $srv->name }}
                                </a>
                            </h2>
                            <p class="text-slate-400 text-sm leading-relaxed">
                                {{ $srv->short_description ?? 'Solusi rekayasa perangkat lunak dan website khusus dari AsterX Solution.' }}
                            </p>
                        </div>

                        @if(!empty($srv->features) && is_array($srv->features))
                            <div class="pt-4 border-t border-slate-800/80 space-y-2.5">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Fitur Utama</span>
                                <ul class="space-y-2">
                                    @foreach(array_slice($srv->features, 0, 4) as $feat)
                                        <li class="flex items-center gap-2.5 text-xs text-slate-300">
                                            <svg class="w-4 h-4 text-blue-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            <span>{{ is_array($feat) ? ($feat['title'] ?? json_encode($feat)) : $feat }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    <div class="pt-8 mt-6 border-t border-slate-800/80 flex items-center justify-between">
                        <a href="{{ route('services.show', $srv->slug) }}" class="text-sm font-semibold text-blue-400 group-hover:text-blue-300 inline-flex items-center gap-1.5 transition-colors">
                            Pelajari Selengkapnya
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        <a href="{{ route('contact') }}?service={{ $srv->id }}" class="p-2 rounded-lg bg-slate-800/80 hover:bg-blue-600 text-slate-400 hover:text-white transition-all text-xs">
                            Konsultasi
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center rounded-2xl bg-slate-900/40 border border-slate-800 text-slate-400">
                    <p class="text-lg font-medium text-slate-300">Belum ada layanan yang dipublikasikan saat ini.</p>
                    <p class="text-sm text-slate-500 mt-1">Silakan hubungi tim kami langsung untuk kebutuhan custom project.</p>
                    <a href="{{ route('contact') }}" class="btn-primary mt-6 inline-flex">Hubungi Kami</a>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Value Workflow Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="p-8 md:p-12 rounded-3xl bg-slate-900/70 border border-slate-800 relative overflow-hidden">
            <div class="max-w-3xl space-y-4">
                <span class="text-xs font-semibold text-blue-400 uppercase tracking-wider">Tahapan Kerja Kami</span>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-white">Bagaimana AsterX Mewujudkan Solusi Anda?</h3>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Kami menerapkan standar agile berbasis dokumentasi ketat. Anda akan selalu mendapatkan visibilitas penuh melalui portal dashboard client kami.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
                <div class="p-5 rounded-xl bg-slate-950/60 border border-slate-800 space-y-3">
                    <span class="text-2xl font-bold text-blue-400 font-mono">01</span>
                    <h4 class="font-bold text-white text-base">Discovery & Audit</h4>
                    <p class="text-xs text-slate-400 leading-relaxed">Analisis mendalam proses bisnis, target pengguna, dan arsitektur data yang dibutuhkan.</p>
                </div>
                <div class="p-5 rounded-xl bg-slate-950/60 border border-slate-800 space-y-3">
                    <span class="text-2xl font-bold text-blue-400 font-mono">02</span>
                    <h4 class="font-bold text-white text-base">UI/UX & Prototyping</h4>
                    <p class="text-xs text-slate-400 leading-relaxed">Penyusunan wireframe interaktif dan visual design modern yang user-friendly serta konvertif.</p>
                </div>
                <div class="p-5 rounded-xl bg-slate-950/60 border border-slate-800 space-y-3">
                    <span class="text-2xl font-bold text-blue-400 font-mono">03</span>
                    <h4 class="font-bold text-white text-base">Clean Engineering</h4>
                    <p class="text-xs text-slate-400 leading-relaxed">Implementasi backend & frontend berbasis clean code Laravel, aman dari kerentanan.</p>
                </div>
                <div class="p-5 rounded-xl bg-slate-950/60 border border-slate-800 space-y-3">
                    <span class="text-2xl font-bold text-blue-400 font-mono">04</span>
                    <h4 class="font-bold text-white text-base">QA, Deploy & Handover</h4>
                    <p class="text-xs text-slate-400 leading-relaxed">Uji coba menyeluruh, deployment cloud optimal, serta panduan dokumentasi lengkap.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Consultation CTA -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
        <h3 class="text-3xl font-extrabold text-white">Butuh Solusi Custom yang Tidak Tercantum?</h3>
        <p class="text-slate-400 text-base max-w-xl mx-auto">
            Kami siap mendiskusikan kebutuhan arsitektur khusus, integrasi API pihak ketiga, hingga migrasi sistem legacy.
        </p>
        <div>
            <a href="{{ route('contact') }}" class="btn-primary text-base py-3 px-8">
                Jadwalkan Diskusi Teknis &rarr;
            </a>
        </div>
    </section>
</div>
@endsection
