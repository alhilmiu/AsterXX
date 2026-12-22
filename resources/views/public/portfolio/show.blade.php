@extends('layouts.public')
@section('title', $portfolio->seo_title ?: $portfolio->title . ' — AsterX Solution')
@section('meta_description', $portfolio->seo_description ?: ($portfolio->summary ?: 'Studi kasus website dan sistem digital AsterX Solution.'))
@push('head')
<style>
.ax-pf {color:#102241;overflow-wrap:anywhere}
.ax-pf .pf-head,.ax-pf .pf-end {text-align:center;padding:clamp(122px,10vw,162px) 6% 52px;background:linear-gradient(white,#edf5ff)}
.ax-pf .pf-head h1 {font-size:clamp(38px,5vw,76px);letter-spacing:-.055em;line-height:1.1;text-wrap:balance;max-width:990px;margin:16px auto}
.ax-pf h2 {font-size:clamp(27px,2.35vw,38px);letter-spacing:-.04em;line-height:1.17;margin:12px 0}
.ax-pf p {color:#495c72;line-height:1.65;white-space:pre-line}
.ax-pf .pf-head p {max-width:680px;margin:auto;font-size:18px;text-wrap:balance}
.ax-pf .pf-wrap {max-width:1180px;width:86%;margin:50px auto 72px}
.ax-pf .pf-label {font-size:15px;font-weight:700;color:#214dc4}
.ax-pf .pf-grid {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:54px 38px}
.ax-pf .pf-frame {display:grid;width:100%;align-self:center;place-items:center;aspect-ratio:1.56;background:#e2edfc;padding:7%;border-radius:20px;overflow:hidden}
.ax-pf .pf-frame img {width:100%;height:100%;min-height:0;object-fit:contain;object-position:center;border-radius:8px}
.ax-pf .pf-frame {grid-template-rows:minmax(0,1fr);grid-template-columns:minmax(0,1fr)}
.ax-pf :nth-child(3n+2)>.pf-frame {background:#f6e8de}
.ax-pf :nth-child(3n)>.pf-frame {background:#dcefea}
.ax-pf .pf-actions,.ax-pf .pf-tags {display:flex;align-items:center;flex-wrap:wrap;gap:12px 20px;margin-top:22px}
.ax-pf .pf-tags {gap:8px;margin-top:14px}
.ax-pf .pf-tags span {font-size:13px;padding:5px 12px;border-radius:20px;background:#eff4fc;color:#345176}
.ax-pf .pf-link {color:#214dc4;font-weight:700;display:inline-flex;align-items:center;gap:9px}
.ax-pf .pf-link:after {content:'';width:15px;height:15px;flex:none;background:currentColor;mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3E%3Cpath d='M3 17L17 3M3 3H17V17' stroke='black' stroke-width='2' fill='none'/%3E%3C/svg%3E") center/contain no-repeat}
.ax-pf .pf-button {background:#214dc4;color:white;display:inline-flex;align-items:center;padding:12px 21px;border-radius:40px;font-weight:700}
.ax-pf .pf-button:hover {background:#102241}
.ax-pf a:not(.pf-button):hover {text-decoration:underline;text-underline-offset:4px}
.ax-pf .pf-end {padding:26px 6% 64px}
.ax-pf .pf-end a {margin-top:16px}
@media(max-width:800px){
.ax-pf .pf-wrap {width:87%;margin:32px auto 48px}
.ax-pf .pf-grid {grid-template-columns:1fr;gap:38px}
.ax-pf .pf-head {padding:116px 6% 36px}
.ax-pf .pf-head p {font-size:16px}
.ax-pf .pf-actions {font-size:15px;gap:12px 16px}
.ax-pf .pf-frame {border-radius:15px}
}
.ax-pf .pf-head .pf-actions {justify-content:center}
.ax-pf .pf-cover {max-width:960px;margin:0 auto 42px}
.ax-pf .pf-data {display:flex;flex-wrap:wrap;gap:24px 7%;padding:28px 0;border-block:1px solid #d5e0ef}
.ax-pf dt {color:#526680;font-size:14px;margin-bottom:5px}
.ax-pf dd {font-size:18px;font-weight:700}
.ax-pf .pf-story {margin:48px 0}
.ax-pf .pf-features {padding:30px;background:#eff5fe;border-radius:18px}
.ax-pf ul {display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,240px),1fr));gap:14px 30px;padding:12px 0 0 18px;list-style:disc}
.ax-pf li::marker {color:#214dc4}
.ax-pf .pf-gallery {margin:54px 0 24px}
.ax-pf figure:only-child {grid-column:1/-1}
.ax-pf figcaption {margin-top:12px;color:#495c72}
</style>
@endpush
@section('content')
@php
    $url = trim((string) $portfolio->project_url);
    $gallery = $portfolio->portfolioImages->filter(fn ($photo) => $photo->media?->path);
@endphp
<div class="ax-pf">
    <div class="pf-head">
        <nav class="pf-label" aria-label="Jejak halaman"><a href="{{ route('home') }}">Beranda</a> / <a href="{{ route('portfolio.index') }}">Portofolio</a></nav>
        <h1>{{ $portfolio->title }}</h1>
        <p>{{ $portfolio->summary }}</p>
        @if(filter_var($url, FILTER_VALIDATE_URL) && preg_match('~^https?://~i', $url))
            <div class="pf-actions"><a class="pf-link pf-button" href="{{ $url }}" target="_blank" rel="noopener noreferrer">Lihat website</a></div>
        @endif
    </div>
    <div class="pf-wrap">
        @if($portfolio->coverMedia?->path)
            <a class="pf-frame pf-cover" href="{{ $portfolio->coverMedia->url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka sampul ukuran penuh">
                <img src="{{ $portfolio->coverMedia->url }}" alt="{{ $portfolio->title }}" fetchpriority="high">
            </a>
        @endif
        <dl class="pf-data">
            <div><dt>Klien</dt><dd>{{ $portfolio->client_label ?: 'Dirahasiakan' }}</dd></div>
            <div><dt>Kategori</dt><dd>{{ $portfolio->category ?: 'Proyek digital' }}</dd></div>
            @if($portfolio->project_year)
                <div><dt>Tahun</dt><dd>{{ $portfolio->project_year }}</dd></div>
            @endif
            @if(is_array($portfolio->technologies) && $portfolio->technologies)
                <div><dt>Teknologi</dt><dd>
                    @foreach($portfolio->technologies as $tech)
                        {{ is_array($tech) ? ($tech['name'] ?? $tech['title'] ?? json_encode($tech)) : $tech }}{{ $loop->last ? '' : ' · ' }}
                    @endforeach
                </dd></div>
            @endif
        </dl>
        @if($portfolio->challenge || $portfolio->solution)
            <div class="pf-grid pf-story">
                @foreach(['Tantangan' => $portfolio->challenge, 'Solusi' => $portfolio->solution] as $label => $text)
                    @if($text)
                        <section><h2>{{ $label }}</h2><p>{{ $text }}</p></section>
                    @endif
                @endforeach
            </div>
        @endif
        @if(is_array($portfolio->features) && $portfolio->features)
            <section class="pf-features">
                <h2>Fitur utama</h2>
                <ul>
                    @foreach($portfolio->features as $feature)
                        <li>{{ is_array($feature) ? ($feature['name'] ?? $feature['title'] ?? json_encode($feature)) : $feature }}</li>
                    @endforeach
                </ul>
            </section>
        @endif
        @if($gallery->isNotEmpty())
            <h2 class="pf-gallery">Galeri proyek</h2>
            <div class="pf-grid">
                @foreach($gallery as $photo)
                    <figure>
                        <a class="pf-frame" href="{{ $photo->media->url }}" target="_blank" rel="noopener noreferrer">
                            <img src="{{ $photo->media->url }}" loading="lazy" alt="{{ $photo->alt_text ?: ($photo->caption ?: $portfolio->title) }}">
                        </a>
                        @if($photo->caption)
                            <figcaption>{{ $photo->caption }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        @endif
        <div class="pf-actions"><a class="pf-link" href="{{ route('portfolio.index') }}">Semua portofolio</a></div>
    </div>
    <section class="pf-end">
        <h2>Ceritakan kebutuhan bisnis Anda.</h2>
        <a class="pf-link pf-button" href="{{ route('contact') }}">Diskusikan proyek</a>
    </section>
</div>
@endsection
