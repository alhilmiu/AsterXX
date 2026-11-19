@extends('layouts.public')

@section('title', 'Portofolio Karya & Studi Kasus — AsterX Solution')
@section('meta_description', 'Lihat karya website, aplikasi SaaS, dashboard manajemen, dan solusi transformasi digital yang sukses kami bangun untuk klien kami.')

@section('content')
<div class="space-y-24 py-12 md:py-20">
    <!-- Header Hero -->
    <section class="relative pt-16 pb-8 overflow-hidden text-center">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-blue-900/20 via-navy-950 to-navy-950 -z-10"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-semibold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                Proven Track Record
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                Portofolio Proyek & <span class="bg-gradient-to-r from-blue-400 to-indigo-300 bg-clip-text text-transparent">Studi Kasus Nyata</span>
            </h1>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto leading-relaxed">
                Setiap karya mencerminkan komitmen kami terhadap kode yang bersih, visual modern berdaya pikat, dan ketahanan performa jangka panjang.
            </p>
        </div>
    </section>

    <!-- Portfolio Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($portfolios as $item)
                <div class="group flex flex-col justify-between rounded-3xl bg-slate-900/60 border border-slate-800/80 hover:border-slate-700 overflow-hidden transition-all duration-300 shadow-xl">
                    <div>
                        <!-- Cover image or fallback illustration -->
                        <div class="relative aspect-[16/10] bg-slate-800/80 overflow-hidden flex items-center justify-center">
                            @if($item->coverMedia && $item->coverMedia->file_path)
                                <img src="{{ asset('storage/' . $item->coverMedia->file_path) }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="p-8 text-center space-y-2">
                                    <div class="w-12 h-12 rounded-2xl bg-blue-600/20 text-blue-400 flex items-center justify-center font-bold mx-auto">
                                        AX
                                    </div>
                                    <span class="text-xs font-semibold text-slate-400 block">{{ $item->client_label ?? 'AsterX Solution' }}</span>
                                </div>
                            @endif

                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 rounded-full bg-slate-900/80 backdrop-blur-md border border-white/10 text-slate-300 text-[11px] font-semibold uppercase tracking-wider">
                                    {{ $item->category ?: 'Development' }}
                                </span>
                            </div>

                            @if($item->project_year)
                                <div class="absolute top-4 right-4">
                                    <span class="px-2.5 py-1 rounded-full bg-slate-900/80 backdrop-blur-md border border-white/10 text-slate-400 text-[11px] font-mono">
                                        {{ $item->project_year }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Info -->
                        <div class="p-6 sm:p-8 space-y-4">
                            <div>
                                <span class="text-xs font-semibold text-blue-400">{{ $item->client_label ?? 'Klien Terverifikasi' }}</span>
                                <h2 class="text-xl font-bold text-white group-hover:text-blue-400 transition-colors mt-1">
                                    <a href="{{ route('portfolio.show', $item->slug) }}">
                                        {{ $item->title }}
                                    </a>
                                </h2>
                            </div>

                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed line-clamp-3">
                                {{ $item->summary }}
                            </p>

                            @if(!empty($item->technologies) && is_array($item->technologies))
                                <div class="flex flex-wrap gap-1.5 pt-2">
                                    @foreach(array_slice($item->technologies, 0, 4) as $tech)
                                        <span class="px-2 py-0.5 rounded-md bg-slate-800 text-[11px] font-mono text-slate-300 border border-slate-700/60">
                                            {{ is_array($tech) ? ($tech['name'] ?? json_encode($tech)) : $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Footer Link -->
                    <div class="p-6 sm:p-8 pt-0">
                        <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
                            <a href="{{ route('portfolio.show', $item->slug) }}" class="text-xs font-semibold text-blue-400 group-hover:text-blue-300 inline-flex items-center gap-1.5 transition-colors">
                                Baca Studi Kasus
                                <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                            @if($item->project_url)
                                <a href="{{ $item->project_url }}" target="_blank" rel="noopener noreferrer" class="text-slate-500 hover:text-white transition-colors" title="Buka Website">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center rounded-3xl bg-slate-900/40 border border-slate-800 text-slate-400 space-y-4">
                    <p class="text-base text-slate-300 font-semibold">Portofolio proyek sedang dalam proses kurasi publik.</p>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">Sebagian besar proyek kami berada di bawah NDA korporat. Hubungi kami untuk meminta presentasi portofolio privat.</p>
                    <a href="{{ route('contact') }}" class="btn-primary inline-flex text-xs">Minta Akses Portofolio Privat</a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($portfolios->hasPages())
            <div class="mt-12 flex justify-center">
                {{ $portfolios->links() }}
            </div>
        @endif
    </section>

    <!-- Consultation CTA -->
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
        <h3 class="text-3xl font-extrabold text-white">Ingin Mewujudkan Proyek Serupa?</h3>
        <p class="text-slate-400 text-sm max-w-lg mx-auto">
            Ceritakan ide sistem atau rencana website Anda. Tim kami akan menyiapkan blueprint arsitektur awal tanpa pungutan biaya.
        </p>
        <a href="{{ route('contact') }}" class="btn-primary py-3.5 px-8 text-sm">
            Diskusikan Proyek Anda &rarr;
        </a>
    </section>
</div>
@endsection
