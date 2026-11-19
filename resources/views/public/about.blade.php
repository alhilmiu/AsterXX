@extends('layouts.public')

@section('title', 'Tentang Kami — AsterX Solution')
@section('meta_description', 'Mengenal AsterX Solution, digital agency dan software house yang berfokus pada rekayasa web modern, keamanan, dan skalabilitas bisnis.')

@section('content')
<div class="space-y-24 py-12 md:py-20">
    <!-- Header Hero -->
    <section class="relative pt-16 pb-8 overflow-hidden text-center">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-blue-900/20 via-navy-950 to-navy-950 -z-10"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-semibold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                About AsterX Solution
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                Membangun Masa Depan Digital Bisnis Anda, <span class="bg-gradient-to-r from-blue-400 to-indigo-300 bg-clip-text text-transparent">Truly Made for You.</span>
            </h1>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto leading-relaxed">
                Kami adalah studio rekayasa perangkat lunak dan agency digital yang mendedikasikan keahlian kami untuk menghadirkan sistem web berstandar enterprise tanpa kompromi.
            </p>
        </div>
    </section>

    <!-- Company Story & Philosophy -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <span class="text-xs font-semibold text-blue-400 uppercase tracking-wider">Filosofi Kami</span>
                <h2 class="text-3xl font-extrabold text-white leading-snug">
                    Bukan Sekadar Menulis Kode, Kami Merancang Solusi Bisnis Berkelanjutan.
                </h2>
                <div class="space-y-4 text-slate-300 text-sm leading-relaxed">
                    <p>
                        AsterX Solution didirikan dengan keyakinan bahwa setiap bisnis berhak memiliki infrastruktur digital yang kokoh, cepat, dan aman. Kami menolak praktik pembuatan aplikasi serampangan yang rapuh dan sulit dikembangkan di kemudian hari.
                    </p>
                    <p>
                        Dengan memadukan arsitektur framework Laravel modern, metodologi UI/UX berbasis riset konversi, dan manajemen proyek yang transparan, kami memastikan setiap rupiah investasi teknologi Anda memberikan imbal hasil nyata.
                    </p>
                </div>

                <div class="pt-4 grid grid-cols-2 gap-6 border-t border-slate-800">
                    <div>
                        <div class="text-3xl font-extrabold text-blue-400 font-mono">100%</div>
                        <div class="text-xs text-slate-400 mt-1 font-medium">Kepemilikan Source Code Penuh</div>
                    </div>
                    <div>
                        <div class="text-3xl font-extrabold text-blue-400 font-mono">SLA</div>
                        <div class="text-xs text-slate-400 mt-1 font-medium">Garansi Dukungan Pasca Handover</div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 p-8 sm:p-10 rounded-3xl bg-slate-900/60 border border-slate-800 space-y-8">
                <h3 class="text-xl font-bold text-white">4 Pilar Nilai Inti AsterX</h3>
                
                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="p-2.5 rounded-xl bg-blue-500/10 text-blue-400 shrink-0 mt-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-base">Clean & Maintainable Architecture</h4>
                            <p class="text-xs text-slate-400 mt-1 leading-relaxed">Kode bersih, modular, dan didokumentasikan rapi agar mudah dipelihara oleh tim internal Anda kapan saja.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="p-2.5 rounded-xl bg-indigo-500/10 text-indigo-400 shrink-0 mt-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-base">Enterprise Grade Security</h4>
                            <p class="text-xs text-slate-400 mt-1 leading-relaxed">Proteksi menyeluruh terhadap kerentanan data, enkripsi password modern, dan validasi request ketat.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="p-2.5 rounded-xl bg-cyan-500/10 text-cyan-400 shrink-0 mt-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-base">Performa & Kecepatan Akses</h4>
                            <p class="text-xs text-slate-400 mt-1 leading-relaxed">Optimasi query database, caching cerdas, dan aset modern yang memuat halaman dalam hitungan milidetik.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="p-2.5 rounded-xl bg-emerald-500/10 text-emerald-400 shrink-0 mt-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-base">Komunikasi Jujur & Terbuka</h4>
                            <p class="text-xs text-slate-400 mt-1 leading-relaxed">Pelaporan timeline transparan melalui ERP internal kami, tanpa janji kosong atau kejutan biaya di akhir.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Technology Stack Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="text-xs font-semibold text-blue-400 uppercase tracking-wider">Tech Ecosystem</span>
            <h2 class="text-3xl font-extrabold text-white">Teknologi Modern yang Kami Kuasai</h2>
            <p class="text-slate-400 text-sm">Standar teknologi teruji industri yang menjamin kehandalan sistem operasional Anda.</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <div class="p-6 rounded-2xl bg-slate-900/60 border border-slate-800 text-center space-y-2">
                <span class="text-xl font-bold text-white block">Laravel</span>
                <span class="text-[11px] text-slate-400 font-mono">Backend Engine</span>
            </div>
                        <div class="p-6 rounded-2xl bg-slate-900/60 border border-slate-800 text-center space-y-2">
                <span class="text-xl font-bold text-white block">Node.Js</span>
                <span class="text-[11px] text-slate-400 font-mono">Backend Engine</span>
            </div>
            <div class="p-6 rounded-2xl bg-slate-900/60 border border-slate-800 text-center space-y-2">
                <span class="text-xl font-bold text-white block">Tailwind CSS</span>
                <span class="text-[11px] text-slate-400 font-mono">Modern UI System</span>
            </div>
            <div class="p-6 rounded-2xl bg-slate-900/60 border border-slate-800 text-center space-y-2">
                <span class="text-xl font-bold text-white block">MySQL / PgSQL</span>
                <span class="text-[11px] text-slate-400 font-mono">Relational Data</span>
            </div>
            <div class="p-6 rounded-2xl bg-slate-900/60 border border-slate-800 text-center space-y-2">
                <span class="text-xl font-bold text-white block">Alpine.js</span>
                <span class="text-[11px] text-slate-400 font-mono">Reactive Frontend</span>
            </div>
            <div class="p-6 rounded-2xl bg-slate-900/60 border border-slate-800 text-center space-y-2">
                <span class="text-xl font-bold text-white block">Redis</span>
                <span class="text-[11px] text-slate-400 font-mono">Cache & Queues</span>
            </div>

        </div>
    </section>

    <!-- Consultation CTA -->
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
        <h3 class="text-3xl font-extrabold text-white">Mari Memulai Kolaborasi</h3>
        <p class="text-slate-400 text-sm max-w-lg mx-auto">
            Tim kami siap mendengar tantangan bisnis Anda dan merumuskan roadmap teknologi terbaik.
        </p>
        <a href="{{ route('contact') }}" class="btn-primary py-3.5 px-8 text-sm">
            Hubungi Tim AsterX &rarr;
        </a>
    </section>
</div>
@endsection
