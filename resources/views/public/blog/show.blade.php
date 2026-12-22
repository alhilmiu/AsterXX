@extends('layouts.public')

@section('title', $post->meta_title ?: $post->title . ' — AsterX Solution')
@section('meta_description', $post->meta_description ?: ($post->excerpt ?: Str::limit(strip_tags($post->content), 150)))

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
.ax-journal .mast {padding:112px 6% 36px}
.ax-journal .stories {gap:36px}
.ax-journal .cover {border-radius:14px}
}
.ax-journal .banner {display:block;max-width:100%;max-height:620px;width:auto;margin:0 auto 42px;border-radius:18px}
.ax-journal .reader {max-width:720px;margin:auto}
.ax-journal .body-copy {font:400 clamp(17px,1.35vw,19px)/1.83 DM,sans-serif;color:#283d56}
.ax-journal .body-copy :is(h2,h3,h4) {color:#102241;line-height:1.28;margin:1.6em 0 .55em;font-size:1.35em}
.ax-journal .body-copy h2 {font-size:1.65em}
.ax-journal .body-copy :is(p,ul,ol,figure,pre,blockquote,table) {margin:0 0 1.15em}
.ax-journal .body-copy :is(img,video,iframe) {max-width:100%;border-radius:12px}
.ax-journal .body-copy :is(img,video) {height:auto}
.ax-journal .body-copy a {color:#214dc4;text-decoration:underline}
.ax-journal .body-copy ul {list-style:disc;padding-left:1.5em}
.ax-journal .body-copy ol {list-style:decimal;padding-left:1.5em}
.ax-journal .body-copy blockquote {border-left:3px solid #214dc4;padding:14px 20px;background:#f1f6ff}
.ax-journal .body-copy blockquote p:last-child {margin:0}
.ax-journal .body-copy :is(pre,table) {display:block;overflow:auto;max-width:100%}
.ax-journal .body-copy pre {background:#102241;color:white;padding:20px;border-radius:12px;font-size:.87em}
.ax-journal .body-copy :is(td,th) {border:1px solid #cad8eb;padding:8px 12px}
.ax-journal .tags {display:flex;flex-wrap:wrap;gap:10px 18px;padding-top:24px;color:#214dc4}
.ax-journal .other {border-top:1px solid #d9e4f3;padding-top:42px;margin-top:52px}
.ax-journal .other h2 {font-size:clamp(28px,3vw,40px);margin-bottom:26px}
</style>
@endpush

@section('content')
@php
    $body = (string) $post->content;
    $words = preg_split('/\s+/u', strip_tags(str_replace('>', '> ', $body)), -1, PREG_SPLIT_NO_EMPTY);
    $minutes = max(1, (int) ceil(count($words ?: []) / 200));
@endphp
<div class="ax-journal">
    <article>
        <div class="mast">
            <nav class="kicker" aria-label="Jejak halaman">
                <a href="{{ route('home') }}">Beranda</a> / <a href="{{ route('blog.index') }}">Blog</a>
                @if($post->category)
                    / {{ $post->category->name }}
                @endif
            </nav>
            <h1>{{ $post->title }}</h1>
            <div class="meta">
                <strong>{{ $post->author?->name ?: 'Tim AsterX' }}</strong>
                @if($post->published_at)
                    <time datetime="{{ $post->published_at->toAtomString() }}">{{ $post->published_at->copy()->locale('id')->translatedFormat('d F Y') }}</time>
                @endif
                <span>± {{ $minutes }} menit baca</span>
            </div>
        </div>
        <div class="shell">
            @if($post->featuredMedia?->file_path)
                <img class="banner" src="{{ $post->featuredMedia->url }}" alt="{{ $post->title }}" fetchpriority="high">
            @endif
            <div class="reader">
                <div class="body-copy">
                    @if($body === strip_tags($body))
                        {!! nl2br(e($body)) !!}
                    @else
                        {!! $post->content !!}
                    @endif
                </div>
                @if($post->tags->isNotEmpty())
                    <div class="tags">
                        @foreach($post->tags as $tag)
                            <span>#{{ $tag->name }}</span>
                        @endforeach
                    </div>
                @endif
                <a class="read" href="{{ route('blog.index') }}">Semua artikel</a>
            </div>
        </div>
    </article>
    @if($relatedPosts->isNotEmpty())
        <section class="shell other">
            <h2>Artikel terkait</h2>
            <div class="stories">
                @foreach($relatedPosts as $rel)
                    <a class="story" href="{{ route('blog.show', $rel->slug) }}">
                        @if($rel->featuredMedia?->file_path)
                            <div class="cover"><img src="{{ $rel->featuredMedia->url }}" alt="" loading="lazy"></div>
                        @endif
                        <div class="copy">
                            <span class="meta">{{ $rel->published_at?->copy()->locale('id')->translatedFormat('d M Y') }}</span>
                            <h3>{{ $rel->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($rel->excerpt ?: strip_tags((string) $rel->content), 90) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
