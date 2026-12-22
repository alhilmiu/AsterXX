@extends('layouts.public')

@section('title', 'Blog & Wawasan Teknologi — AsterX Solution')
@section('meta_description', 'Artikel, tutorial, analisis arsitektur web, dan tren teknologi modern dari tim engineer dan desainer AsterX Solution.')

@push('head')
<style>
.ax-journal {color:#102241;overflow-wrap:anywhere;padding-bottom:72px}
.ax-journal .mast {padding:clamp(126px,10vw,166px) 6% 50px;text-align:center;background:linear-gradient(white,#edf5ff)}
.ax-journal h1 {max-width:960px;margin:16px auto;font-size:clamp(36px,4.7vw,68px);line-height:1.12;letter-spacing:-.05em;text-wrap:balance}
.ax-journal .kicker {font-size:15px;font-weight:700;color:#214dc4}
.ax-journal .meta {font-size:14px;line-height:1.6;color:#526680;display:flex;gap:5px 14px;flex-wrap:wrap}
.ax-journal .mast .meta {justify-content:center}
.ax-journal .shell {width:86%;max-width:1180px;margin:48px auto 0}
.ax-journal .stories {display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,305px),1fr));gap:44px 30px}
.ax-journal .cover {display:grid;place-items:center;position:relative;aspect-ratio:16/10;overflow:hidden;border-radius:18px;background:linear-gradient(130deg,#edf7ff,#cfdbff)}
.ax-journal .cover img {position:absolute;width:100%;height:100%;object-fit:cover}
.ax-journal .cover img.mark {width:32%;height:auto;opacity:.85}
.ax-journal .story h2,.ax-journal .story h3 {font:700 24px/1.25 Manrope,sans-serif;letter-spacing:-.035em;margin:10px 0}
.ax-journal .story p {color:#495c72;line-height:1.65;margin:12px 0 0}
.ax-journal .copy {padding-top:18px}
.ax-journal .read {display:inline-flex;align-items:center;gap:12px;margin-top:20px;font-weight:700;color:#214dc4}
.ax-journal .read:after {content:'';width:9px;height:9px;border:solid currentColor;border-width:2px 2px 0 0;transform:rotate(45deg)}
.ax-journal a:hover {color:#214dc4;text-decoration:underline;text-underline-offset:4px}
.ax-journal .story:hover .read {text-decoration:underline}
@media(hover:hover) and (prefers-reduced-motion:no-preference){
.ax-journal .cover img {transition:transform .35s}
.ax-journal .story:hover .cover img {transform:scale(1.035)}
}
@media(max-width:760px){
.ax-journal .shell {width:87%;margin-top:32px}
.ax-journal .mast {
    text-align: center;
    padding: clamp(88px, 7vw, 112px) 6% 32px;
    background: linear-gradient(white, #edf5ff);
}
.ax-journal .stories {gap:36px}
.ax-journal .cover {border-radius:14px}
}
.ax-journal .mast p {color:#495c72;font-size:clamp(16px,1.4vw,20px);text-wrap:balance}
.ax-journal .pages {margin-top:56px}
.ax-journal .empty {text-align:center;padding:32px 0}
@media(min-width:860px){
.ax-journal .lead-story {grid-column:1/-1;display:grid;grid-template-columns:53% minmax(0,1fr);gap:5%;align-items:center;border-bottom:1px solid #dae5f3;padding-bottom:42px}
.ax-journal .lead-story .copy {padding-top:0}
.ax-journal .lead-story h2 {font-size:clamp(28px,2.7vw,40px)}
}
.ax-journal .shell {
    margin-top: 30px;
}

.ax-journal .mast h1 {
    margin: 10px auto 12px;
}

@media (max-width: 760px) {
    .ax-journal .mast {
        padding: 96px 6% 26px;
    }

    .ax-journal .shell {
        margin-top: 24px;
    }
}
</style>
@endpush

@section('content')
<div class="ax-journal">
    <div class="mast">
        <span class="kicker">Blog AsterX</span>
        <h1>Catatan dari balik layar.</h1>
        <p>Ide dan panduan praktis untuk membangun website dan mengelola bisnis digital.</p>
    </div>
    <div class="shell">
        <div class="stories">
            @forelse($posts as $post)
                @php
                    $lead = $loop->first && $posts->onFirstPage();
                    $link = route('blog.show', $post->slug);
                    $excerpt = $post->excerpt ?: \Illuminate\Support\Str::squish(strip_tags((string) $post->content));
                @endphp
                <article class="story {{ $lead ? 'lead-story' : '' }}">
                    <a class="cover" href="{{ $link }}" aria-label="{{ $post->title }}">
                        @if($post->featuredMedia?->file_path)
                            <img src="{{ $post->featuredMedia->url }}" alt="" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                        @else
                            <img class="mark" src="{{ asset('soft09/favicon.png') }}" alt="">
                        @endif
                    </a>
                    <div class="copy">
                        <div class="meta">
                            <span class="kicker">{{ $post->category?->name ?: 'AsterX' }}</span>
                            @if($post->published_at)
                                <time datetime="{{ $post->published_at->toAtomString() }}">{{ $post->published_at->copy()->locale('id')->translatedFormat('d M Y') }}</time>
                            @endif
                        </div>
                        <h2><a href="{{ $link }}">{{ $post->title }}</a></h2>
                        <div class="meta">{{ $post->author?->name ?: 'Tim AsterX' }}</div>
                        <p>{{ \Illuminate\Support\Str::limit($excerpt, $lead ? 180 : 110) }}</p>
                        <a class="read" href="{{ $link }}" aria-label="Baca {{ $post->title }}">Baca artikel</a>
                    </div>
                </article>
            @empty
                <div class="empty">
                    <h2>Belum ada artikel terbit.</h2>
                    <a class="read" href="{{ route('portfolio.index') }}">Lihat portofolio kami</a>
                </div>
            @endforelse
        </div>
        @if($posts->hasPages())
            <div class="pages">{{ $posts->links() }}</div>
        @endif
    </div>
</div>
@endsection
