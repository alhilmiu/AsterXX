@extends('layouts.public')

@section('title', $post->meta_title ?: $post->title . ' — AsterX Solution')
@section('meta_description', $post->meta_description ?: ($post->excerpt ?: Str::limit(strip_tags($post->content), 150)))

@section('content')
<div class="space-y-16 py-12 md:py-20">
    <!-- Breadcrumb & Header Hero -->
    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 space-y-8">
        <nav class="flex items-center gap-2 text-xs text-slate-400 font-medium">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a>
            <span>/</span>
            <a href="{{ route('blog.index') }}" class="hover:text-white transition-colors">Blog</a>
            @if($post->category)
                <span>/</span>
                <span class="text-slate-400">{{ $post->category->name }}</span>
            @endif
        </nav>

        <header class="space-y-6">
            @if($post->category)
                <span class="inline-block px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-semibold">
                    {{ $post->category->name }}
                </span>
            @endif

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight">
                {{ $post->title }}
            </h1>

            <div class="flex items-center gap-4 text-xs text-slate-400 pt-2 border-b border-slate-800 pb-6">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full bg-blue-600/20 text-blue-400 flex items-center justify-center font-bold text-xs">
                        {{ substr($post->author->name ?? 'A', 0, 1) }}
                    </div>
                    <span class="text-slate-200 font-medium">{{ $post->author->name ?? 'Tim Editorial AsterX' }}</span>
                </div>
                <span>•</span>
                <span>{{ $post->published_at ? $post->published_at->format('d F Y') : 'Draft' }}</span>
            </div>
        </header>

        <!-- Cover Image -->
        @if($post->featuredMedia && $post->featuredMedia->file_path)
            <div class="rounded-3xl overflow-hidden border border-slate-800 aspect-[16/9]">
                <img src="{{ asset('storage/' . $post->featuredMedia->file_path) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <!-- Article Content -->
        <div class="prose prose-invert prose-blue max-w-none text-slate-300 text-base sm:text-lg leading-relaxed space-y-6">
            {!! $post->content !!}
        </div>

        <!-- Tags -->
        @if($post->tags->isNotEmpty())
            <div class="pt-8 border-t border-slate-800 flex items-center gap-2 flex-wrap">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider mr-2">Topik:</span>
                @foreach($post->tags as $tag)
                    <span class="px-3 py-1 rounded-lg bg-slate-900 border border-slate-800 text-xs text-slate-300">
                        #{{ $tag->name }}
                    </span>
                @endforeach
            </div>
        @endif
    </article>

    <!-- Related Articles -->
    @if($relatedPosts->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 border-t border-slate-800 space-y-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-white">Artikel Terkait</h2>
                    <p class="text-xs text-slate-400 mt-1">Eksplorasi topik menarik lainnya dari tim kami.</p>
                </div>
                <a href="{{ route('blog.index') }}" class="text-xs font-semibold text-blue-400 hover:text-blue-300">
                    Semua Artikel &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($relatedPosts as $rel)
                    <a href="{{ route('blog.show', $rel->slug) }}" class="group block p-6 rounded-2xl bg-slate-900/50 border border-slate-800 hover:border-slate-700 transition-all">
                        <span class="text-xs text-slate-400">{{ $rel->published_at ? $rel->published_at->format('d M Y') : '' }}</span>
                        <h4 class="font-bold text-white group-hover:text-blue-400 transition-colors text-base mt-2 line-clamp-2">{{ $rel->title }}</h4>
                        <p class="text-xs text-slate-400 mt-2 line-clamp-2">{{ $rel->excerpt ?: Str::limit(strip_tags($rel->content), 90) }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
