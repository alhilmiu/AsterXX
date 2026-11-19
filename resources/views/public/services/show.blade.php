@extends('layouts.public')

@section('title', $service->seo_title ?: $service->name . ' — AsterX Solution')
@section('meta_description', $service->seo_description ?: ($service->short_description ?: 'Layanan ' . $service->name . ' profesional dari AsterX Solution.'))

@section('content')
<div class="space-y-20 py-12 md:py-20">
    <!-- Breadcrumb & Header Hero -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <nav class="flex items-center gap-2 text-xs text-slate-400 mb-6 font-medium">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
            <span>/</span>
            <a href="{{ route('services.index') }}" class="hover:text-white transition-colors">Layanan</a>
            <span>/</span>
            <span class="text-blue-400 font-semibold">{{ $service->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-8 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                    Solusi Spesialis
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight">
                    {{ $service->name }}
                </h1>
                <p class="text-lg text-slate-300 leading-relaxed">
                    {{ $service->short_description ?? 'Layanan profesional dengan standar rekayasa software teruji dari AsterX Solution.' }}
                </p>
                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="{{ route('contact') }}?service={{ $service->id }}" class="btn-primary py-3 px-6 text-sm">
                        Konsultasikan Project Ini &rarr;
                    </a>
                    <a href="#packages" class="btn-secondary py-3 px-6 text-sm">
                        Lihat Pilihan Paket
                    </a>
                </div>
            </div>

            <div class="lg:col-span-4 p-6 rounded-2xl bg-slate-900/60 border border-slate-800 space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-400">Ikhtisar Layanan</h3>
                <div class="space-y-3 text-xs">
                    <div class="flex justify-between py-2 border-b border-slate-800 text-slate-300">
                        <span>Kategori</span>
                        <span class="font-semibold text-white">Software & Web Development</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-800 text-slate-300">
                        <span>Pilihan Paket</span>
                        <span class="font-semibold text-white">{{ $service->packages->count() }} Paket</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-800 text-slate-300">
                        <span>SLA Dukungan</span>
                        <span class="font-semibold text-white">Dedicated Engineer</span>
                    </div>
                    <div class="flex justify-between py-2 text-slate-300">
                        <span>Garansi Maintenance</span>
                        <span class="font-semibold text-emerald-400">Tersedia</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content & Features -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-8 space-y-10">
                <div class="p-8 sm:p-10 rounded-3xl bg-slate-900/50 border border-slate-800/80 space-y-6">
                    <h2 class="text-2xl font-bold text-white">Deskripsi Lengkap</h2>
                    <div class="prose prose-invert prose-slate max-w-none text-slate-300 leading-relaxed text-sm sm:text-base space-y-4">
                        @if($service->description)
                            {!! nl2br(e($service->description)) !!}
                        @else
                            <p>AsterX Solution menghadirkan solusi {{ $service->name }} yang dirancang khusus untuk meningkatkan skalabilitas, kecepatan akses, dan keamanan aset digital bisnis Anda.</p>
                            <p>Setiap baris kode dioptimalkan untuk efisiensi resource, performa loading ultra-cepat, dan kemudahan pengembangan fitur di masa mendatang tanpa menimbulkan technical debt.</p>
                        @endif
                    </div>
                </div>

                @if(!empty($service->features) && is_array($service->features))
                    <div class="space-y-6">
                        <h2 class="text-2xl font-bold text-white">Fitur & Keunggulan Utama</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($service->features as $feat)
                                <div class="p-5 rounded-xl bg-slate-900/40 border border-slate-800/80 flex items-start gap-3.5">
                                    <div class="p-1.5 rounded-lg bg-blue-500/10 text-blue-400 shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-white">
                                            {{ is_array($feat) ? ($feat['title'] ?? json_encode($feat)) : $feat }}
                                        </h3>
                                        @if(is_array($feat) && !empty($feat['description']))
                                            <p class="text-xs text-slate-400 mt-1 leading-relaxed">{{ $feat['description'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-4 space-y-8">
                <div class="p-6 rounded-2xl bg-gradient-to-b from-blue-900/20 to-slate-900/60 border border-blue-500/20 space-y-5">
                    <div class="w-10 h-10 rounded-xl bg-blue-500/20 flex items-center justify-center text-blue-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Diskusi Kebutuhan Khusus</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Punya workflow unik atau integrasi sistem ERP eksternal? Konsultasikan arsitektur impian Anda bersama Senior Solution Architect kami.
                    </p>
                    <a href="{{ route('contact') }}?service={{ $service->id }}" class="btn-primary w-full text-xs py-2.5">
                        Ajukan Pertanyaan Teknis
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Packages Section -->
    <section id="packages" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 pt-8">
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <h2 class="text-3xl font-extrabold text-white">Paket & Investasi</h2>
            <p class="text-slate-400 text-sm">Pilih paket yang paling sesuai dengan target dan skala pertumbuhan bisnis Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($service->packages as $pkg)
                <div class="relative flex flex-col justify-between p-8 rounded-2xl bg-slate-900/70 border {{ $pkg->is_featured ? 'border-blue-500 shadow-lg shadow-blue-500/10 ring-1 ring-blue-500' : 'border-slate-800' }} space-y-6">
                    @if($pkg->is_featured)
                        <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-3 py-1 rounded-full bg-blue-600 text-white text-[11px] font-bold tracking-wider uppercase">
                            Paling Populer
                        </div>
                    @endif

                    <div class="space-y-4">
                        <div>
                            <h3 class="text-xl font-bold text-white">{{ $pkg->name }}</h3>
                            <p class="text-xs text-slate-400 mt-1">{{ $pkg->description }}</p>
                        </div>

                        <div class="pt-4 border-t border-slate-800">
                            <div class="flex items-baseline gap-1">
                                <span class="text-xs text-slate-400 font-semibold">Rp</span>
                                <span class="text-3xl font-extrabold text-white">{{ number_format($pkg->price, 0, ',', '.') }}</span>
                            </div>
                            <span class="text-[11px] text-slate-500 uppercase tracking-wider font-medium">
                                {{ $pkg->pricing_type?->label() ?? 'Project' }}
                            </span>
                        </div>

                        @if(!empty($pkg->features) && is_array($pkg->features))
                            <div class="pt-4 border-t border-slate-800 space-y-2.5">
                                <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Cakupan Paket:</span>
                                <ul class="space-y-2">
                                    @foreach($pkg->features as $item)
                                        <li class="flex items-start gap-2.5 text-xs text-slate-300">
                                            <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            <span>{{ is_array($item) ? ($item['name'] ?? json_encode($item)) : $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    <div class="pt-6 border-t border-slate-800">
                        <a href="{{ route('contact') }}?service={{ $service->id }}&package={{ $pkg->id }}" class="w-full {{ $pkg->is_featured ? 'btn-primary' : 'btn-secondary' }} py-2.5 text-xs text-center block">
                            Pilih Paket Ini
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center rounded-2xl bg-slate-900/30 border border-slate-800 text-slate-400 text-sm">
                    Paket spesifik untuk layanan ini sedang disesuaikan. Hubungi tim kami untuk penawaran kustom.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Related Portfolios -->
    @if($relatedPortfolios->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 pt-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-white">Studi Kasus Terkait</h2>
                    <p class="text-xs text-slate-400 mt-1">Implementasi nyata yang telah kami selesaikan untuk klien.</p>
                </div>
                <a href="{{ route('portfolio.index') }}" class="text-xs font-semibold text-blue-400 hover:text-blue-300">
                    Semua Portofolio &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedPortfolios as $item)
                    <a href="{{ route('portfolio.show', $item->slug) }}" class="group block p-5 rounded-2xl bg-slate-900/50 border border-slate-800 hover:border-slate-700 transition-all">
                        <div class="aspect-video w-full rounded-xl bg-slate-800/80 mb-4 flex items-center justify-center text-slate-600 font-bold text-sm">
                            {{ $item->client_label ?? 'AsterX Case Study' }}
                        </div>
                        <h4 class="font-bold text-white group-hover:text-blue-400 transition-colors text-base">{{ $item->title }}</h4>
                        <p class="text-xs text-slate-400 mt-1.5 line-clamp-2">{{ $item->summary }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
