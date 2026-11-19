@extends('layouts.public')

@section('title', $portfolio->title . ' — Case Study AsterX Solution')
@section('meta_description', $portfolio->summary ?: 'Studi kasus implementasi sistem dan website oleh AsterX Solution.')

@section('content')
<div class="space-y-20 py-12 md:py-20">
    <!-- Breadcrumb & Header Hero -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <nav class="flex items-center gap-2 text-xs text-slate-400 mb-6 font-medium">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
            <span>/</span>
            <a href="{{ route('portfolio.index') }}" class="hover:text-white transition-colors">Portfolio</a>
            <span>/</span>
            <span class="text-blue-400 font-semibold">{{ $portfolio->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-8 space-y-6">
                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-semibold uppercase tracking-wider">
                        {{ $portfolio->category ?: 'Studi Kasus' }}
                    </span>
                    @if($portfolio->project_year)
                        <span class="px-3 py-1 rounded-full bg-slate-800 text-slate-400 text-xs font-mono">
                            Tahun {{ $portfolio->project_year }}
                        </span>
                    @endif
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight">
                    {{ $portfolio->title }}
                </h1>

                <p class="text-lg text-slate-300 leading-relaxed">
                    {{ $portfolio->summary }}
                </p>

                @if($portfolio->project_url)
                    <div class="pt-2">
                        <a href="{{ $portfolio->project_url }}" target="_blank" rel="noopener noreferrer" class="btn-primary py-3 px-6 text-xs inline-flex items-center gap-2">
                            Kunjungi Live URL
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Meta Box -->
            <div class="lg:col-span-4 p-6 sm:p-8 rounded-3xl bg-slate-900/60 border border-slate-800 space-y-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Informasi Proyek</h3>
                
                <div class="space-y-4 text-xs">
                    <div class="flex justify-between py-2 border-b border-slate-800 text-slate-300">
                        <span class="text-slate-400">Klien</span>
                        <span class="font-semibold text-white">{{ $portfolio->client_label ?? 'Confidential' }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-800 text-slate-300">
                        <span class="text-slate-400">Kategori</span>
                        <span class="font-semibold text-white">{{ ucfirst($portfolio->category) }}</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-800 text-slate-300">
                        <span class="text-slate-400">Peran Kami</span>
                        <span class="font-semibold text-white">Full-Cycle Engineering</span>
                    </div>
                </div>

                @if(!empty($portfolio->technologies) && is_array($portfolio->technologies))
                    <div class="pt-3 border-t border-slate-800 space-y-2">
                        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Teknologi Digunakan:</span>
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach($portfolio->technologies as $tech)
                                <span class="px-2.5 py-1 rounded-md bg-slate-800 text-[11px] font-mono text-blue-300 border border-slate-700/80">
                                    {{ is_array($tech) ? ($tech['name'] ?? json_encode($tech)) : $tech }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Main Case Study Content -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-12">
            <!-- Gallery / Media Preview -->
            @if($portfolio->portfolioImages->isNotEmpty())
                <div class="space-y-4">
                    <h2 class="text-xl font-bold text-white">Dokumentasi Visual Antarmuka</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($portfolio->portfolioImages as $img)
                            @if($img->media && $img->media->file_path)
                                <div class="rounded-2xl overflow-hidden border border-slate-800 bg-slate-900/50">
                                    <img src="{{ asset('storage/' . $img->media->file_path) }}" alt="{{ $img->caption ?? $portfolio->title }}" class="w-full h-auto object-cover">
                                    @if($img->caption)
                                        <div class="p-3 text-xs text-slate-400 border-t border-slate-800/80 bg-slate-950/40">
                                            {{ $img->caption }}
                                        </div>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Challenge & Solution Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @if($portfolio->challenge)
                    <div class="p-8 rounded-3xl bg-slate-900/60 border border-slate-800 space-y-4">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <h2 class="text-2xl font-bold text-white">Tantangan Klien</h2>
                        <div class="text-slate-300 text-sm leading-relaxed whitespace-pre-line">
                            {{ $portfolio->challenge }}
                        </div>
                    </div>
                @endif

                @if($portfolio->solution)
                    <div class="p-8 rounded-3xl bg-slate-900/60 border border-slate-800 space-y-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h2 class="text-2xl font-bold text-white">Solusi Rekayasa Kami</h2>
                        <div class="text-slate-300 text-sm leading-relaxed whitespace-pre-line">
                            {{ $portfolio->solution }}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Features Built -->
            @if(!empty($portfolio->features) && is_array($portfolio->features))
                <div class="p-8 sm:p-10 rounded-3xl bg-slate-900/40 border border-slate-800 space-y-6">
                    <h2 class="text-2xl font-bold text-white">Fitur Teknis yang Berhasil Dibangun</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($portfolio->features as $item)
                            <div class="p-4 rounded-xl bg-slate-950/60 border border-slate-800 flex items-start gap-3">
                                <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span class="text-xs text-slate-300">{{ is_array($item) ? ($item['name'] ?? json_encode($item)) : $item }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Consultation CTA -->
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
        <h3 class="text-3xl font-extrabold text-white">Siap Membangun Solusi Digital Anda Sendiri?</h3>
        <p class="text-slate-400 text-sm max-w-lg mx-auto">
            Jadwalkan sesi konsultasi gratis bersama Lead Architect AsterX Solution untuk merencanakan transformasi digital bisnis Anda.
        </p>
        <a href="{{ route('contact') }}" class="btn-primary py-3.5 px-8 text-sm">
            Mulai Diskusi &rarr;
        </a>
    </section>
</div>
@endsection
