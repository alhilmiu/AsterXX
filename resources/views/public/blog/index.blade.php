@extends('layouts.public')

@section('title', 'Blog & Wawasan Teknologi — AsterX Solution')
@section('meta_description', 'Artikel, tutorial, analisis arsitektur web, dan tren teknologi modern dari tim engineer dan desainer AsterX Solution.')

@section('content')
<div class="space-y-24 py-12 md:py-20">
    <!-- Header Hero -->
    <section class="relative pt-16 pb-8 overflow-hidden text-center">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-blue-900/20 via-navy-950 to-navy-950 -z-10"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-semibold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                Engineering & Design Journal
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                Wawasan & Publikasi <span class="bg-gradient-to-r from-blue-400 to-indigo-300 bg-clip-text text-transparent">Teknologi Modern</span>
            </h1>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto leading-relaxed">
                Eksplorasi mendalam seputar software engineering, best practices Laravel, keamanan web, dan strategi UI/UX digital.
            </p>
        </div>
    </section>

    <!-- Articles Grid -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($posts as $post)
                <article class="group flex flex-col justify-between rounded-3xl bg-slate-900/60 border border-slate-800/80 hover:border-slate-700 overflow-hidden transition-all duration-300 shadow-xl">
                    <div>
                        <!-- Cover / Thumbnail -->
                        <div class="relative aspect-[16/10] bg-slate-800/80 overflow-hidden flex items-center justify-center">
                            @if($post->featuredMedia && $post->featuredMedia->file_path)
                                <img src="{{ asset('storage/' . $post->featuredMedia->file_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="p-8 text-center space-y-2">
                                    <div class="w-10 h-10 rounded-xl bg-blue-600/20 text-blue-400 flex items-center justify-center font-bold mx-auto text-xs">
                                        AX
                                    </div>
                                    <span class="text-xs font-semibold text-slate-500 block">AsterX Journal</span>
                                </div>
                            @endif

                            @if($post->category)
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1 rounded-full bg-slate-900/80 backdrop-blur-md border border-white/10 text-blue-300 text-[11px] font-semibold">
                                        {{ $post->category->name }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Info -->
                        <div class="p-6 sm:p-8 space-y-4">
                            <div class="flex items-center gap-3 text-xs text-slate-400">
                                <span>{{ $post->published_at ? $post->published_at->format('d M Y') : 'Draft' }}</span>
                                <span>•</span>
                                <span>{{ $post->author->name ?? 'Tim Editorial' }}</span>
                            </div>

                            <h2 class="text-xl font-bold text-white group-hover:text-blue-400 transition-colors leading-snug">
                                <a href="{{ route('blog.show', $post->slug) }}">
                                    {{ $post->title }}
                                </a>
                            </h2>

                            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed line-clamp-3">
                                {{ $post->excerpt ?: Str::limit(strip_tags($post->content), 120) }}
                            </p>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8 pt-0">
                        <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
                            <a href="{{ route('blog.show', $post->slug) }}" class="text-xs font-semibold text-blue-400 group-hover:text-blue-300 inline-flex items-center gap-1.5 transition-colors">
                                Baca Selengkapnya
                                <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full py-20 text-center rounded-3xl bg-slate-900/40 border border-slate-800 text-slate-400 space-y-4">
                    <p class="text-base text-slate-300 font-semibold">Belum ada artikel publikasi saat ini.</p>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">Tim engineer kami sedang menyusun artikel teknis terbaru. Kunjungi kembali dalam waktu dekat.</p>
                </div>
            @endforelse
        </div>

        @if($posts->hasPages())
            <div class="mt-12 flex justify-center">
                {{ $posts->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
