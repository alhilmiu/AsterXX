@extends('layouts.public')

@section('title', 'AsterX Solution — Truly Made for You.')
@section('meta_description', 'AsterX Solution adalah digital agency profesional yang merancang website korporasi, sistem informasi kustom, dan aplikasi web modern berstandar enterprise.')

@section('content')
<div class="ax-page">
    <section class="ax-hero" aria-labelledby="ax-title">
        <h1 id="ax-title">Teknologi yang<br class="ax-small"> membuat<br class="ax-wide"> bisnis<br class="ax-small"> lebih sederhana.</h1>
        <p>Website dan sistem digital yang dirancang sesuai kebutuhan Anda.</p>
        <a class="ax-pill" href="{{ route('contact') }}">Diskusikan proyek <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 17 17 3M3 3h14v14"/></svg></a>
        @php
            $heroSlots = [
                ['left', 'Endymata', 'endymata'],
                ['right', 'Osnergi', 'osnergi'],
                ['center', 'Mazi Yan Makeup', 'mazi'],
            ];
            $heroProjects = \App\Models\Portfolio::published()
                ->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()))
                ->with('coverMedia')
                ->latest('published_at')->latest('id')
                ->get(['id', 'title', 'client_label', 'slug', 'project_url', 'cover_media_id', 'summary', 'category']);
        @endphp
        <div class="ax-work" role="group" aria-label="Website pilihan">
            @foreach($heroSlots as [$position, $brand, $image])
                @php
                    $key = $image === 'mazi' ? 'maziyan' : $image;
                    $project = $heroProjects->first(function ($item) use ($key) {
                        foreach ([$item->title, $item->client_label, $item->slug] as $field) {
                            if (str_contains(preg_replace('/[^a-z0-9]/', '', strtolower((string) $field)), $key)) {
                                return true;
                            }
                        }
                        return false;
                    });
                    $external = trim((string) $project?->project_url);
                    $live = filter_var($external, FILTER_VALIDATE_URL)
                        && in_array(strtolower(parse_url($external, PHP_URL_SCHEME)), ['http', 'https'], true);
                    $destination = $live ? $external : ($project ? route('portfolio.show', $project->slug) : route('portfolio.index'));
                    $preview = $project?->coverMedia?->url ?? asset('soft09/' . $image . '.webp');
                @endphp
                <a href="{{ $destination }}" class="ax-project"
                   @if($live) target="_blank" rel="noopener noreferrer" @endif
                   aria-label="{{ $live ? 'Buka website ' . $brand . ' di tab baru' : 'Lihat portofolio ' . $brand }}">
                    <img class="ax-{{ $position }}" src="{{ $preview }}" alt="{{ $brand }}"
                         width="1440" height="956" fetchpriority="{{ $position === 'center' ? 'high' : 'auto' }}">
                </a>
            @endforeach
        </div>
    </section>

    @php
        $featured = $heroProjects->take(3);
        $clients = $heroProjects->pluck('client_label')->filter()->unique()->take(4);
    @endphp
    @if($clients->isNotEmpty())
        <section class="wrap clients">
            <b>Klien kami</b>
            <div class="names">
                @foreach($clients as $client)
                    <strong>{{ $client }}</strong>
                @endforeach
            </div>
        </section>
    @endif
    <section class="wrap split">
        <div>
            <b>Layanan</b>
            <h2>Apa yang ingin Anda bangun?</h2>
            <a class="jump" href="{{ route('services.index') }}">Semua layanan <svg width="17" height="17" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 17 17 3M3 3h14v14"/></svg></a>
        </div>
        <div>
            @forelse($services as $srv)
                <article>
                    <small>{{ sprintf('%02d', $loop->iteration) }}</small>
                    <div>
                        <h3><a href="{{ route('services.show', $srv->slug) }}">{{ $srv->name }}</a></h3>
                        <p>{{ $srv->short_description }}</p>
                    </div>
                    <span aria-hidden="true"><svg width="17" height="17" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 17 17 3M3 3h14v14"/></svg></span>
                </article>
            @empty
                <a class="jump" href="{{ route('contact') }}">Konsultasikan kebutuhan Anda <svg width="17" height="17" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 17 17 3M3 3h14v14"/></svg></a>
            @endforelse
        </div>
    </section>
    <section class="shade" id="portofolio">
        <div class="wrap">
            <b>Portofolio</b>
            <h2>Karya yang berbicara.</h2>
            <p class="intro">Setiap proyek berangkat dari kebutuhan yang berbeda. Temukan bagaimana kami menerjemahkannya menjadi pengalaman digital.</p>
            <div class="cases">
                @foreach($featured as $item)
                    @php
                        $url = trim((string) $item->project_url);
                        $hasUrl = filter_var($url, FILTER_VALIDATE_URL)
                            && in_array(strtolower(parse_url($url, PHP_URL_SCHEME)), ['https', 'http'], true);
                        $detail = route('portfolio.show', $item->slug);
                    @endphp
                    <figure class="{{ $item->coverMedia ? '' : 'plain' }}">
                        @if($item->coverMedia)
                            <div>
                                <a href="{{ $hasUrl ? $url : $detail }}" @if($hasUrl) target="_blank" rel="noopener noreferrer" @endif>
                                    <img src="{{ $item->coverMedia->url }}" alt="{{ $item->title }}" loading="lazy" width="1440" height="956">
                                </a>
                            </div>
                        @endif
                        <figcaption>
                            <h3>{{ $item->title }}</h3>
                            <strong>{{ $item->category }}</strong>
                            <p>{{ $item->summary }}</p>
                            <div class="actions">
                                @if($hasUrl)
                                    <a class="jump" href="{{ $url }}" target="_blank" rel="noopener noreferrer">Lihat Website <svg width="17" height="17" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 17 17 3M3 3h14v14"/></svg></a>
                                @endif
                                <a class="jump" href="{{ $detail }}">Detail proyek</a>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
            <a class="jump" href="{{ route('portfolio.index') }}">Semua portofolio <svg width="17" height="17" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 17 17 3M3 3h14v14"/></svg></a>
        </div>
    </section>
    <section class="wrap">
        <b>Proses kerja</b>
        <h2>Dari ide sampai tayang.</h2>
        <div class="grid6">
            <div><small>01</small><h3>Konsultasi</h3><p>Ceritakan apa yang ingin Anda permudah dalam bisnis sehari-hari.</p></div>
            <div><small>02</small><h3>Analisis kebutuhan</h3><p>Bersama tim Anda, kami menentukan fitur yang perlu dibuat lebih dulu.</p></div>
            <div><small>03</small><h3>Desain antarmuka</h3><p>Anda meninjau rancangan halaman dan alur pengguna sebelum kami menulis kode.</p></div>
            <div><small>04</small><h3>Pengembangan</h3><p>Kami membangun fitur dan menghubungkannya dengan sistem yang Anda gunakan.</p></div>
            <div><small>05</small><h3>Pengujian</h3><p>Kita coba alur utama bersama, dari layar ponsel hingga desktop.</p></div>
            <div><small>06</small><h3>Peluncuran</h3><p>Kami membantu menayangkan website dan memandu tim Anda mengelola konten.</p></div>
        </div>
    </section>
    @foreach($testimonials as $t)
        <section class="quote">
            @if($loop->first)
                <b>Testimoni</b>
            @endif
            <blockquote>“{{ $t->quote }}”</blockquote>
            <p>{{ implode(' · ', array_filter([$t->client_display_name, $t->role, $t->company])) }}</p>
        </section>
    @endforeach
    @if($faqs->isNotEmpty())
        <section class="wrap split">
            <div><b>Pertanyaan umum</b><h2>Sebelum kita mulai.</h2></div>
            <div>
                @foreach($faqs as $faq)
                    <details name="ax-faq" @if($loop->first) open @endif>
                        <summary>{{ $faq->question }}</summary>
                        <p>{{ $faq->answer }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    @endif
    <section class="contact">
        <h2>Apa yang bisa kami<br>permudah untuk Anda?</h2>
        <a class="ax-pill" href="{{ route('contact') }}">Diskusikan proyek <svg width="17" height="17" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 17 17 3M3 3h14v14"/></svg></a>
        <div><a class="jump" href="{{ route('pricing') }}">Lihat harga</a></div>
    </section>
</div>
@endsection

@push('head')
<style>
    .ax-work .ax-project img { aspect-ratio: 1440 / 956; object-fit: cover; object-position: top center; }
    .ax-work .ax-project:focus-visible img { outline: 3px solid #214dc4; outline-offset: 3px; z-index: 2; }
    @media (hover: hover) {
        .ax-work .ax-project:hover img { box-shadow: 0 10px 30px #10224126; border-color: #668ddc; }
    }

.ax-page .ax-hero {background:linear-gradient(white,#eef5ff 45%,#dae7fc 82%,white)}
.ax-page .wrap {width:86%;max-width:1180px;margin:auto;padding:106px 0}
.ax-page .clients {text-align:center;padding:52px 0 78px;border-bottom:1px solid #dae3ef}
.ax-page .names {display:flex;justify-content:space-evenly;align-items:center;font-size:clamp(14px,2vw,30px);margin-top:36px;letter-spacing:-.04em}


.ax-page .split {display:grid;grid-template-columns:40% 1fr;gap:7%}
.ax-page b, .ax-page small {color:#214dc4;font-size:14px;font-weight:700}
.ax-page b {display:inline-flex;align-items:center;gap:10px}
.ax-page b:before {content:"";width:24px;height:2px;background:currentColor}
.ax-page h2 {font-size:clamp(38px,4vw,58px);letter-spacing:-.055em;line-height:1.13;margin:18px 0 0;text-wrap:balance}
.ax-page h3 {font-size:26px;line-height:1.25}
.ax-page .wrap p, .ax-page .quote p {color:#51637b;font-size:17px;line-height:1.65;margin-top:12px}
.ax-page article, .ax-page details {border-bottom:1px solid #d9e1ef;padding:26px 0}
.ax-page article {display:grid;grid-template-columns:32px 1fr 30px;gap:18px}
.ax-page article:first-child, .ax-page details:first-child {padding-top:0}
.ax-page article span, .ax-page summary:after {color:#214dc4;font-size:24px}
.ax-page .shade {background:#f3f7fe}
.ax-page .cases {display:grid;grid-template-columns:1fr 1fr;gap:48px 36px;margin-top:52px}
.ax-page figure:first-child {grid-column:1/-1;display:grid;grid-template-columns:60% 1fr;align-items:center;gap:5%}
.ax-page figure>div {padding:8%;border-radius:22px;background:#dde6ef}
.ax-page figure:nth-child(2)>div {background:#f2e2d3}.ax-page figure:nth-child(3)>div {background:#d4e4ff}
.ax-page figure img {border-radius:9px;box-shadow:0 14px 30px #19284619}
.ax-page figcaption {padding-top:24px}
.ax-page figcaption strong {display:block;margin-top:8px;color:#244f9b;font-size:15px}
.ax-page .grid6 {display:grid;grid-template-columns:repeat(3,1fr);gap:48px;margin-top:64px}
.ax-page .grid6 div {border-top:1px solid #ccd8ed;padding-top:20px}
.ax-page .grid6 h3 {margin-top:18px}
.ax-page .quote, .ax-page .contact {text-align:center;background:#ecf3ff;padding:86px 6%}
.ax-page blockquote {font:700 clamp(26px,3vw,42px)/1.32 Manrope;max-width:850px;margin:26px auto;letter-spacing:-.04em}
.ax-page summary {cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:15px;font-weight:bold;font-size:19px}
.ax-page summary:after {content:"+"}.ax-page details[open] summary:after {content:"−"}
.ax-page .contact {background:linear-gradient(white,#d4e4ff);padding-top:34px}
.ax-page .contact .ax-pill {background:#214dc4;margin-top:32px}


@media(max-width:760px){
.ax-page .wrap {padding:58px 0;width:87%}.ax-page .clients {padding:26px 0 42px}.ax-page .names {justify-content:space-between;font-size:3.45vw;margin-top:22px}
.ax-page .split, .ax-page .cases, .ax-page .grid6, .ax-page figure:first-child {display:block}
.ax-page h2 {font-size:34px}.ax-page h3 {font-size:21px}
.ax-page .wrap p, .ax-page .quote p {font-size:15px;margin-top:7px}
.ax-page .split>div+div, .ax-page .cases, .ax-page .grid6 {margin-top:32px}
.ax-page article {grid-template-columns:22px 1fr 20px;gap:8px;padding:20px 0}.ax-page article span {font-size:19px}
.ax-page figure+figure {margin-top:32px}.ax-page figcaption {padding-top:16px}.ax-page figure>div {border-radius:14px}
.ax-page .grid6 div {position:relative;padding:18px 0 18px 40px}.ax-page .grid6 small {position:absolute;left:0}.ax-page .grid6 h3 {margin:0}
.ax-page .quote, .ax-page .contact {padding:46px 6%}.ax-page .contact {padding-top:0}.ax-page blockquote {font-size:23px}
.ax-page summary {font-size:16px}.ax-page details {padding:18px 0}
}

.ax-page .names {flex-wrap:wrap;gap:22px}
.ax-page .intro {max-width:640px}
.ax-page .cases {align-items:start}
.ax-page figure img {width:100%;aspect-ratio:1440/956;object-fit:cover;object-position:top}
.ax-page figure.plain {display:block;grid-column:auto;border-top:1px solid #bdcde2}
.ax-page .jump {display:inline-flex;align-items:center;gap:8px;font-weight:700;color:#214dc4;margin-top:22px}
.ax-page .jump:hover, .ax-page article a:hover {color:#102241;text-decoration:underline}
.ax-page .actions {display:flex;gap:22px;flex-wrap:wrap}
.ax-page .wrap, .ax-page .quote {overflow-wrap:anywhere}
.ax-page .quote+.quote {padding-top:10px}
.ax-page article>div, .ax-page .split>div, .ax-page figure, .ax-page figcaption {min-width:0}
.ax-page summary::-webkit-details-marker {display:none}
.ax-page details[open] summary:after {content:'−'}
@media(max-width:760px){
.ax-page .names {font-size:16px;justify-content:center}
.ax-page figure:first-child {display:block}
}
</style>
@endpush
