@extends('layouts.public')

@section('title', $service->seo_title ?: $service->name . ' — AsterX Solution')
@section('meta_description', $service->seo_description ?: ($service->short_description ?: 'Layanan ' . $service->name . ' profesional dari AsterX Solution.'))

@push('head')
<style>
.ax-sv {color:#102241;overflow-wrap:anywhere}
.ax-sv .intro,.ax-sv .end {background:linear-gradient(#fff,#e8f1ff);padding:clamp(128px,11vw,174px) 6% 56px;text-align:center}
.ax-sv .end {padding:46px 6% 68px}
.ax-sv h1 {font-size:clamp(36px,4.5vw,68px);line-height:1.1;letter-spacing:-.05em;margin:18px auto;max-width:990px;text-wrap:balance}
.ax-sv h2 {font-size:clamp(30px,3.1vw,47px);line-height:1.16;letter-spacing:-.045em;text-wrap:balance}
.ax-sv h3 {font-size:23px;line-height:1.25;margin:10px 0}
.ax-sv p,.ax-sv li {line-height:1.65;color:#495c72}
.ax-sv .intro p,.ax-sv .end p {max-width:660px;margin:16px auto 0;font-size:18px;text-wrap:balance}
.ax-sv .bound {width:86%;max-width:1180px;margin:auto;padding:64px 0}
.ax-sv .links {display:flex;flex-wrap:wrap;gap:14px 24px;align-items:center;margin-top:24px}
.ax-sv .intro .links,.ax-sv .end .links {justify-content:center}
.ax-sv .cta {display:inline-flex;align-items:center;gap:15px;border-radius:40px;background:#214dc4;color:white;font-weight:700;padding:13px 22px}
.ax-sv .cta:hover {background:#102241}
.ax-sv .link,.ax-sv small {color:#214dc4;font-weight:700}
.ax-sv .link:hover,.ax-sv h2 a:hover {text-decoration:underline;text-underline-offset:4px}
.ax-sv .cta:after,.ax-sv .go:after {content:"";display:inline-block;width:15px;height:15px;background:currentColor;mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20'%3E%3Cpath d='M3 17L17 3M3 3H17V17' stroke='black' stroke-width='2' fill='none'/%3E%3C/svg%3E") center/contain no-repeat}
.ax-sv .go:after {margin-left:10px;vertical-align:middle}
.ax-sv .tint {background:#f4f8ff}
.ax-sv .gridset {display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:28px;margin-top:32px}
.ax-sv .line {border-top:1px solid #cbd9ed;padding:22px 0 0}
.ax-sv ul {padding:0;list-style:none;display:grid;gap:9px;margin-top:20px}
.ax-sv li {padding-left:22px;position:relative;font-size:15px}
.ax-sv li:before {content:"";position:absolute;top:7px;left:2px;width:6px;height:10px;border:solid #214dc4;border-width:0 1.8px 1.8px 0;transform:rotate(45deg)}
@media(max-width:760px){
.ax-sv .intro {padding:114px 6% 38px}
.ax-sv .intro p,.ax-sv .end p {font-size:16px}
.ax-sv .bound {width:87%;padding:42px 0}
.ax-sv .end {padding:34px 6% 52px}
.ax-sv .gridset {gap:20px}
}
.ax-sv .overview {display:grid;grid-template-columns:32% 1fr;gap:6%}
.ax-sv .overview p {white-space:pre-line}
.ax-sv .overview img {width:100%;margin-top:22px;border-radius:14px}
.ax-sv .plan {display:flex;flex-direction:column;background:white;border:1px solid #cfddf1;border-radius:20px;padding:clamp(20px,2vw,32px)}
.ax-sv .featured {border:2px solid #214dc4}
.ax-sv .price {font:700 clamp(24px,2vw,32px)/1.3 Manrope,sans-serif;letter-spacing:-.04em;margin:18px 0 4px}
.ax-sv .plan .links {padding-top:26px;margin-top:auto}
.ax-sv .plan .cta {justify-content:center;width:100%}
.ax-sv .case img {width:100%;aspect-ratio:16/10;object-fit:cover;object-position:top;border-radius:14px;margin-bottom:18px}
.ax-sv .case:hover h3 {color:#214dc4}
.ax-sv #packages {scroll-margin-top:12px}
.ax-sv .note {font-size:15px;margin-top:14px}
@media(max-width:760px){.ax-sv .overview {display:block}.ax-sv .overview h2 {margin-bottom:20px}}
</style>
@endpush
@section('content')
<div class="ax-sv">
    <div class="intro">
        <nav aria-label="Jejak halaman">
            <a href="{{ route('home') }}">Beranda</a> / <a class="link" href="{{ route('services.index') }}">Layanan</a>
        </nav>
        <h1>{{ $service->name }}</h1>
        <p>{{ $service->short_description }}</p>
        <div class="links">
            <a class="cta" href="{{ route('contact', ['service' => $service->id]) }}">Diskusikan proyek</a>
            @if($service->packages->isNotEmpty())
                <a class="link" href="#packages">Lihat paket ({{ $service->packages->count() }})</a>
            @endif
        </div>
    </div>
    @if($service->description || $service->imageMedia || (is_array($service->features) && $service->features))
        <section class="bound overview">
            <div>
                <h2>Tentang layanan ini.</h2>
                @if($service->imageMedia)
                    <img src="{{ $service->imageMedia->url }}" alt="{{ $service->name }}" loading="lazy">
                @endif
            </div>
            <div>
                @if($service->description)
                    <p>{{ $service->description }}</p>
                @endif
                @if(is_array($service->features) && $service->features)
                    <ul>
                        @foreach($service->features as $feat)
                            <li>
                                <strong>{{ is_array($feat) ? ($feat['title'] ?? $feat['name'] ?? '') : $feat }}</strong>
                                @if(is_array($feat) && !empty($feat['description']))
                                    <p>{{ $feat['description'] }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    @endif
    <section id="packages" class="tint">
        <div class="bound">
            <h2>Pilihan paket.</h2>
            <p class="note">Harga mencakup jasa pembuatan. Biaya domain dan hosting dihitung terpisah.</p>
            <div class="gridset">
                @forelse($service->packages as $pkg)
                    <article class="plan {{ $pkg->is_featured ? 'featured' : '' }}">
                        @if($pkg->is_featured)
                            <small>Rekomendasi AsterX</small>
                        @endif
                        <h3>{{ $pkg->name }}</h3>
                        <p>{{ $pkg->description }}</p>
                        @if(!is_numeric($pkg->price) || (float) $pkg->price <= 0)
                            <div class="price">Minta penawaran</div>
                            <p>Biaya disesuaikan dengan kebutuhan Anda.</p>
                        @else
                            <div class="price">Rp{{ number_format($pkg->price, 0, ',', '.') }}</div>
                            <p>{{ $pkg->pricing_type?->label() ?? 'Per proyek' }}</p>
                        @endif
                        @if(is_array($pkg->features) && $pkg->features)
                            <ul>
                                @foreach($pkg->features as $feature)
                                    <li>{{ is_array($feature) ? ($feature['name'] ?? $feature['title'] ?? $feature['description'] ?? 'Fitur tambahan') : $feature }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <div class="links">
                            <a class="cta" href="{{ route('contact', ['service' => $service->id, 'package' => $pkg->id]) }}">Pilih paket</a>
                        </div>
                    </article>
                @empty
                    <p>Hubungi kami untuk mendapatkan penawaran sesuai kebutuhan proyek Anda.</p>
                @endforelse
            </div>
        </div>
    </section>
    @if($relatedPortfolios->isNotEmpty())
        <section class="bound">
            <h2>Proyek terkait.</h2>
            <div class="gridset">
                @foreach($relatedPortfolios as $item)
                    <a class="case" href="{{ route('portfolio.show', $item->slug) }}">
                        @if($item->coverMedia)
                            <img src="{{ $item->coverMedia->url }}" alt="" loading="lazy">
                        @endif
                        <small>{{ $item->client_label }}</small>
                        <h3>{{ $item->title }}</h3>
                        <p>{{ $item->summary }}</p>
                    </a>
                @endforeach
            </div>
            <div class="links"><a class="link go" href="{{ route('portfolio.index') }}">Semua portofolio</a></div>
        </section>
    @endif
    <section class="end">
        <h2>Butuh fitur lain?</h2>
        <div class="links"><a class="cta" href="{{ route('contact', ['service' => $service->id]) }}">Diskusikan kebutuhan Anda</a></div>
    </section>
</div>
@endsection
