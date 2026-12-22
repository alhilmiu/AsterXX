@extends('layouts.public')
@section('title', 'Portofolio & Studi Kasus — AsterX Solution')
@section('meta_description', 'Jelajahi website dan sistem digital karya AsterX Solution, dari kebutuhan awal klien sampai hasil pengerjaan.')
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
.ax-pf .pf-info {padding-top:22px}
.ax-pf .pf-meta {display:flex;justify-content:space-between;gap:12px;color:#526680;font-size:14px}
.ax-pf .pf-info .pf-label {display:block;margin-top:10px}
.ax-pf .pf-frame strong {font:700 clamp(22px,3vw,42px)/1.2 Manrope,sans-serif;text-align:center}
.ax-pf .pf-pages {margin-top:54px}
@media(min-width:801px){
.ax-pf article:first-child {grid-column:1/-1;display:grid;grid-template-columns:56% minmax(0,1fr);gap:5%;align-items:center}
.ax-pf article:first-child .pf-info {padding:0}
}
@media(hover:hover) and (prefers-reduced-motion:no-preference){
.ax-pf .pf-frame img {transition:transform .35s}
.ax-pf .pf-frame:hover img {transform:scale(1.035)}
}
</style>
@endpush
@section('content')
<div class="ax-pf">
    <div class="pf-head">
        <span class="pf-label">Portofolio</span>
        <h1>Karya yang berbicara.</h1>
        <p>Setiap proyek berangkat dari kebutuhan yang berbeda. Temukan bagaimana kami menerjemahkannya menjadi pengalaman digital.</p>
    </div>
    <div class="pf-wrap">
        <div class="pf-grid">
            @forelse($portfolios as $item)
                @php
                    $detail = route('portfolio.show', $item->slug);
                    $url = trim((string) $item->project_url);
                    $live = filter_var($url, FILTER_VALIDATE_URL) && preg_match('~^https?://~i', $url);
                @endphp
                <article>
                    <a class="pf-frame" href="{{ $live ? $url : $detail }}" @if($live) target="_blank" rel="noopener noreferrer" @endif
                       aria-label="{{ ($live ? 'Buka website di tab baru — ' : 'Studi kasus — ') . $item->title }}">
                        @if($item->coverMedia?->path)
                            <img src="{{ $item->coverMedia->url }}" alt="{{ $item->title }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                        @else
                            <strong>{{ $item->client_label ?: $item->title }}</strong>
                        @endif
                    </a>
                    <div class="pf-info">
                        <div class="pf-meta"><span>{{ $item->category ?: 'Proyek digital' }}</span><span>{{ $item->project_year }}</span></div>
                        @if($item->client_label && $item->client_label !== $item->title)
                            <span class="pf-label">{{ $item->client_label }}</span>
                        @endif
                        <h2><a href="{{ $detail }}">{{ $item->title }}</a></h2>
                        <p>{{ $item->summary }}</p>
                        @if(is_array($item->technologies) && $item->technologies)
                            <div class="pf-tags">
                                @foreach(array_slice($item->technologies, 0, 4) as $tech)
                                    <span>{{ is_array($tech) ? ($tech['name'] ?? $tech['title'] ?? json_encode($tech)) : $tech }}</span>
                                @endforeach
                            </div>
                        @endif
                        <div class="pf-actions">
                            <a class="pf-button" href="{{ $detail }}">Studi kasus</a>
                            @if($live)
                                <a class="pf-link" href="{{ $url }}" target="_blank" rel="noopener noreferrer">Lihat website</a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div>
                    <h2>Portofolio sedang diperbarui.</h2>
                    <a class="pf-link" href="{{ route('contact') }}">Minta akses portofolio privat</a>
                </div>
            @endforelse
        </div>
        @if($portfolios->hasPages())
            <div class="pf-pages">{{ $portfolios->links() }}</div>
        @endif
    </div>
    <section class="pf-end">
        <h2>Punya proyek serupa?</h2>
        <a class="pf-link pf-button" href="{{ route('contact') }}">Diskusikan proyek</a>
    </section>
</div>
@endsection
