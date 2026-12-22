@extends('layouts.public')

@section('title', 'Layanan Solusi Digital — AsterX Solution')
@section('meta_description', 'Jelajahi portofolio layanan pengembangan website, web application, custom ERP/CRM, dan solusi transformasi digital dari AsterX Solution.')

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
.ax-sv .catalog {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:48px 6%}
.ax-sv .catalog article {display:flex;flex-direction:column;border-top:1px solid #cbd9ed;padding-top:22px}
.ax-sv .catalog h2 {font-size:clamp(24px,2vw,32px);margin:16px 0 12px}
.ax-sv .catalog .links {margin-top:auto;padding-top:24px}
.ax-sv .number {display:flex;justify-content:space-between;align-items:center;color:#214dc4;font-weight:700}
.ax-sv .number span {font-weight:400;font-size:14px;color:#526680}
.ax-sv .catalog ul {grid-template-columns:repeat(2,minmax(0,1fr));column-gap:14px;margin-bottom:4px}
.ax-sv .steps {grid-template-columns:repeat(4,minmax(0,1fr))}
@media(max-width:950px){.ax-sv .steps {grid-template-columns:1fr 1fr}.ax-sv .catalog ul {grid-template-columns:1fr}}
@media(max-width:760px){.ax-sv .catalog {grid-template-columns:1fr;gap:32px}}
@media(max-width:540px){.ax-sv .steps {grid-template-columns:1fr}}
 .ax-sv .catalog article {border:0;padding:0}
.ax-sv .illustration {display:block;border-radius:18px;overflow:hidden;margin-bottom:20px;background:#eef4fd}
.ax-sv .illustration :is(img,svg) {display:block;width:100%;aspect-ratio:560/204;object-fit:cover;object-position:top;transition:transform .35s}
.ax-sv .catalog h2 {font-size:clamp(23px,2vw,29px);margin:9px 0;line-height:1.2}
.ax-sv .catalog p {font-size:16px}
.ax-sv .catalog summary {cursor:pointer;font-size:15px;color:#254981;margin-top:16px;list-style:none}
.ax-sv .catalog summary::before {content:"+";margin-right:8px}
.ax-sv .catalog details[open] summary::before {content:"−"}
.ax-sv .catalog .links {padding-top:18px;font-size:15px}
.ax-sv .catalog .cta {padding:10px 18px}
@media(hover:hover) and (prefers-reduced-motion:no-preference){
.ax-sv .illustration:hover :is(svg,img) {transform:scale(1.04)}
}
</style>
@endpush
@section('content')
<div class="ax-sv">
    <div class="intro">
        <small>Layanan AsterX</small>
        <h1>Apa yang ingin Anda bangun?</h1>
        <p>Mulai dari satu halaman untuk mengenalkan bisnis hingga sistem untuk mengelola pesanan dan pelanggan.</p>
    </div>
    <section class="bound catalog" aria-label="Daftar layanan">
        @forelse($services as $srv)
            <article>
                <a class="illustration" href="{{ route('services.show', $srv->slug) }}" aria-label="Lihat {{ $srv->name }}">
                    @if($srv->imageMedia?->path)
                        <img src="{{ $srv->imageMedia->url }}" alt="" loading="lazy">
                    @else
                        @php
                            $name = strtolower($srv->name . ' ' . $srv->slug);
                            $visual = match (true) {
                                str_contains($name, 'bio link'), str_contains($name, 'biolink') => 0,
                                str_contains($name, 'branding'), str_contains($name, 'portfolio'), str_contains($name, 'portofolio') => 1,
                                str_contains($name, 'katalog'), str_contains($name, 'toko'), str_contains($name, 'commerce') => 4,
                                str_contains($name, 'company profile') => 2,
                                str_contains($name, 'landing') => 3,
                                str_contains($name, 'crm') => 5,
                                default => 6,
                            };
                        @endphp
                        @switch($visual)
                            @case(0)
                                <svg viewBox="0 0 560 204" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                                <rect x="0" y="0" width="560" height="204" rx="0" fill="#ddecff"/>
                                <rect x="176" y="16" width="208" height="280" rx="28" fill="#152747"/>
                                <rect x="182" y="22" width="196" height="280" rx="23" fill="#fff"/>
                                <rect x="254" y="27" width="52" height="8" rx="4" fill="#152747"/>
                                <circle cx="280" cy="63" r="19" fill="#ddecff"/>
                                <text x="268" y="69" font-family="DM" font-size="16" font-weight="700" fill="#2852c1">AX</text>
                                <text x="237" y="100" font-family="DM" font-size="12" font-weight="700" fill="#152747">AsterX Solution</text>
                                <rect x="196" y="112" width="168" height="28" rx="14" fill="#3765da"/>
                                <text x="213" y="130" font-family="DM" font-size="11" font-weight="700" fill="#fff">Konsultasi gratis</text>
                                <text x="340" y="130" font-family="DM" font-size="12" font-weight="700" fill="#fff">+</text>
                                <rect x="196" y="147" width="168" height="28" rx="14" fill="#ddecff"/>
                                <text x="213" y="165" font-family="DM" font-size="11" font-weight="700" fill="#152747">Lihat portofolio</text>
                                <text x="340" y="165" font-family="DM" font-size="12" font-weight="700" fill="#152747">+</text>
                                <rect x="196" y="182" width="168" height="28" rx="14" fill="#ddecff"/>
                                <text x="213" y="200" font-family="DM" font-size="11" font-weight="700" fill="#152747">Hubungi kami</text>
                                <text x="340" y="200" font-family="DM" font-size="12" font-weight="700" fill="#152747">+</text>
                                <rect x="60" y="70" width="135" height="40" rx="20" fill="#fff"/>
                                <circle cx="82" cy="90" r="10" fill="#3765da"/>
                                <text x="99" y="95" font-family="DM" font-size="14" font-weight="700" fill="#152747">Instagram</text>
                                <rect x="362" y="118" width="135" height="40" rx="20" fill="#fff"/>
                                <circle cx="384" cy="138" r="10" fill="#2a9b7c"/>
                                <text x="401" y="143" font-family="DM" font-size="14" font-weight="700" fill="#152747">WhatsApp</text>
                                </svg>
                                @break
                            @case(1)
                                <svg viewBox="0 0 560 204" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                                <rect x="0" y="0" width="560" height="204" rx="0" fill="#f5e7dc"/>
                                <rect x="70" y="24" width="420" height="236" rx="10" fill="#fff"/>
                                <text x="90" y="49" font-family="DM" font-size="15" font-weight="700" fill="#9d5340">AM.</text>
                                <text x="309" y="48" font-family="DM" font-size="9" font-weight="700" fill="#152747">Beranda      Karya      Kontak</text>
                                <rect x="85" y="62" width="390" height="155" rx="0" fill="#f5e7dc"/>
                                <circle cx="388" cy="134" r="62" fill="#edbd98"/>
                                <circle cx="384" cy="119" r="34" fill="#613a32"/>
                                <circle cx="382" cy="123" r="24" fill="#c47e58"/>
                                <path fill="#462b2b" d="M350 128Q339 73 391 84Q419 87 422 145L392 102Q375 124 350 128M315 210Q330 148 382 148Q442 151 454 210Z"/>
                                <text x="105" y="111" font-family="Georgia" font-size="25" font-weight="700" fill="#152747">Amara Putri</text>
                                <text x="105" y="140" font-family="Georgia" font-size="25" font-weight="700" fill="#152747">Visual Designer</text>
                                <rect x="105" y="161" width="110" height="25" rx="13" fill="#9d5340"/>
                                <text x="118" y="177" font-family="DM" font-size="10" font-weight="700" fill="#fff">Lihat karya</text>
                                </svg>
                                @break
                            @case(2)
                                <svg viewBox="0 0 560 204" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                                <rect x="0" y="0" width="560" height="204" rx="0" fill="#dceae7"/>
                                <rect x="70" y="24" width="420" height="236" rx="10" fill="#fff"/>
                                <text x="90" y="49" font-family="DM" font-size="15" font-weight="700" fill="#236b62">FORMA</text>
                                <text x="309" y="48" font-family="DM" font-size="9" font-weight="700" fill="#152747">Beranda      Karya      Kontak</text>
                                <rect x="85" y="62" width="390" height="155" rx="0" fill="#dceae7"/>
                                <path fill="#236b62" d="M296 210V120l32 -11V210Z"/>
                                <path fill="#92b8ac" d="M328 210V109l10 8V210Z"/>
                                <rect x="301" y="120" width="2" height="100" rx="0" fill="#7da89e"/>
                                <rect x="308" y="120" width="2" height="100" rx="0" fill="#7da89e"/>
                                <rect x="315" y="120" width="2" height="100" rx="0" fill="#7da89e"/>
                                <rect x="322" y="120" width="2" height="100" rx="0" fill="#7da89e"/>
                                <path fill="#236b62" d="M337 210V105l32 -11V210Z"/>
                                <path fill="#92b8ac" d="M369 210V94l10 8V210Z"/>
                                <rect x="342" y="105" width="2" height="100" rx="0" fill="#7da89e"/>
                                <rect x="349" y="105" width="2" height="100" rx="0" fill="#7da89e"/>
                                <rect x="356" y="105" width="2" height="100" rx="0" fill="#7da89e"/>
                                <rect x="363" y="105" width="2" height="100" rx="0" fill="#7da89e"/>
                                <path fill="#236b62" d="M378 210V90l32 -11V210Z"/>
                                <path fill="#92b8ac" d="M410 210V79l10 8V210Z"/>
                                <rect x="383" y="90" width="2" height="100" rx="0" fill="#7da89e"/>
                                <rect x="390" y="90" width="2" height="100" rx="0" fill="#7da89e"/>
                                <rect x="397" y="90" width="2" height="100" rx="0" fill="#7da89e"/>
                                <rect x="404" y="90" width="2" height="100" rx="0" fill="#7da89e"/>
                                <path fill="#236b62" d="M419 210V75l32 -11V210Z"/>
                                <path fill="#92b8ac" d="M451 210V64l10 8V210Z"/>
                                <rect x="424" y="75" width="2" height="100" rx="0" fill="#7da89e"/>
                                <rect x="431" y="75" width="2" height="100" rx="0" fill="#7da89e"/>
                                <rect x="438" y="75" width="2" height="100" rx="0" fill="#7da89e"/>
                                <rect x="445" y="75" width="2" height="100" rx="0" fill="#7da89e"/>
                                <text x="105" y="111" font-family="DM" font-size="25" font-weight="700" fill="#152747">Ruang untuk</text>
                                <text x="105" y="140" font-family="DM" font-size="25" font-weight="700" fill="#152747">bertumbuh.</text>
                                <rect x="105" y="161" width="110" height="25" rx="13" fill="#236b62"/>
                                <text x="118" y="177" font-family="DM" font-size="10" font-weight="700" fill="#fff">Tentang kami</text>
                                </svg>
                                @break
                            @case(3)
                                <svg viewBox="0 0 560 204" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                                <rect x="0" y="0" width="560" height="204" rx="0" fill="#e9e6fc"/>
                                <rect x="70" y="24" width="420" height="236" rx="10" fill="#fff"/>
                                <text x="90" y="49" font-family="DM" font-size="15" font-weight="700" fill="#6347cc">Forma Studio</text>
                                <text x="309" y="48" font-family="DM" font-size="9" font-weight="700" fill="#152747">Beranda      Karya      Kontak</text>
                                <rect x="85" y="62" width="390" height="155" rx="0" fill="#e9e6fc"/>
                                <ellipse cx="390" cy="143" rx="24" ry="74" fill="#6347cc" transform="rotate(0 390 143)"/>
                                <ellipse cx="390" cy="143" rx="24" ry="74" fill="#6347cc" transform="rotate(20 390 143)"/>
                                <ellipse cx="390" cy="143" rx="24" ry="74" fill="#6347cc" transform="rotate(40 390 143)"/>
                                <ellipse cx="390" cy="143" rx="24" ry="74" fill="#6347cc" transform="rotate(60 390 143)"/>
                                <ellipse cx="390" cy="143" rx="24" ry="74" fill="#6347cc" transform="rotate(80 390 143)"/>
                                <ellipse cx="390" cy="143" rx="24" ry="74" fill="#6347cc" transform="rotate(100 390 143)"/>
                                <ellipse cx="390" cy="143" rx="24" ry="74" fill="#6347cc" transform="rotate(120 390 143)"/>
                                <ellipse cx="390" cy="143" rx="24" ry="74" fill="#6347cc" transform="rotate(140 390 143)"/>
                                <ellipse cx="390" cy="143" rx="24" ry="74" fill="#6347cc" transform="rotate(160 390 143)"/>
                                <circle cx="390" cy="143" r="26" fill="#ebfd94"/>
                                <text x="105" y="111" font-family="DM" font-size="25" font-weight="700" fill="#152747">Kelas desain</text>
                                <text x="105" y="140" font-family="DM" font-size="25" font-weight="700" fill="#152747">intensif.</text>
                                <rect x="105" y="161" width="110" height="25" rx="13" fill="#6347cc"/>
                                <text x="118" y="177" font-family="DM" font-size="10" font-weight="700" fill="#fff">Daftar sekarang</text>
                                </svg>
                                @break
                            @case(4)
                                <svg viewBox="0 0 560 204" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                                <rect x="0" y="0" width="560" height="204" rx="0" fill="#f5e9cc"/>
                                <rect x="60" y="23" width="440" height="240" rx="12" fill="#fff"/>
                                <text x="81" y="54" font-family="DM" font-size="18" font-weight="700" fill="#152747">Koleksi terbaru</text>
                                <text x="395" y="53" font-family="DM" font-size="10" font-weight="700" fill="#152747">Semua produk</text>
                                <rect x="81" y="72" width="124" height="96" rx="4" fill="#f3eae4"/>
                                <text x="81" y="188" font-family="DM" font-size="12" font-weight="700" fill="#152747">Tote Bag</text>
                                <circle cx="143" cy="111" r="17" fill="none" stroke="#945638" stroke-width="4"/>
                                <rect x="114" y="108" width="58" height="46" rx="4" fill="#bd7850"/>
                                <rect x="217" y="72" width="124" height="96" rx="4" fill="#e4eced"/>
                                <text x="217" y="188" font-family="DM" font-size="12" font-weight="700" fill="#152747">Tumbler</text>
                                <rect x="262" y="94" width="34" height="62" rx="8" fill="#152747"/>
                                <rect x="266" y="85" width="26" height="12" rx="4" fill="#49627b"/>
                                <rect x="353" y="72" width="124" height="96" rx="4" fill="#e8e8dc"/>
                                <text x="353" y="188" font-family="DM" font-size="12" font-weight="700" fill="#152747">Notebook</text>
                                <rect x="391" y="88" width="48" height="64" rx="4" fill="#4b6357"/>
                                <rect x="432" y="88" width="2" height="64" rx="4" fill="#f8d398"/>
                                </svg>
                                @break
                            @case(5)
                                <svg viewBox="0 0 560 204" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                                <rect x="0" y="0" width="560" height="204" rx="0" fill="#e0ecfb"/>
                                <rect x="53" y="22" width="454" height="233" rx="12" fill="#fff"/>
                                <rect x="53" y="22" width="94" height="230" rx="10" fill="#152747"/>
                                <text x="69" y="51" font-family="DM" font-size="15" font-weight="700" fill="#fff">AsterX</text>
                                <text x="69" y="85" font-family="DM" font-size="10" font-weight="700" fill="#fff">Ringkasan</text>
                                <text x="69" y="111" font-family="DM" font-size="10" font-weight="700" fill="#a8bcde">Aktivitas</text>
                                <text x="69" y="137" font-family="DM" font-size="10" font-weight="700" fill="#a8bcde">Laporan</text>
                                <text x="69" y="163" font-family="DM" font-size="10" font-weight="700" fill="#a8bcde">Pengaturan</text>
                                <text x="168" y="54" font-family="DM" font-size="18" font-weight="700" fill="#152747">Penjualan</text>
                                <text x="410" y="52" font-family="DM" font-size="11" font-weight="700" fill="#152747">Bulan ini</text>
                                <rect x="165" y="70" width="193" height="127" rx="8" fill="#f1f6ff"/>
                                <text x="179" y="94" font-family="DM" font-size="11" font-weight="700" fill="#152747">Total transaksi</text>
                                <rect x="180" y="162" width="13" height="20" rx="4" fill="#8bb4ff"/>
                                <rect x="201" y="144" width="13" height="38" rx="4" fill="#2557bb"/>
                                <rect x="222" y="151" width="13" height="31" rx="4" fill="#8bb4ff"/>
                                <rect x="243" y="134" width="13" height="48" rx="4" fill="#2557bb"/>
                                <rect x="264" y="142" width="13" height="40" rx="4" fill="#8bb4ff"/>
                                <rect x="285" y="120" width="13" height="62" rx="4" fill="#2557bb"/>
                                <rect x="306" y="128" width="13" height="54" rx="4" fill="#8bb4ff"/>
                                <rect x="327" y="106" width="13" height="76" rx="4" fill="#2557bb"/>
                                <circle cx="424" cy="129" r="51" fill="#e0ecfb"/>
                                <circle cx="424" cy="129" r="41" fill="none" stroke="#2557bb" stroke-width="20" stroke-dasharray="185 300" transform="rotate(-90 424 129)"/>
                                <circle cx="424" cy="129" r="31" fill="#fff"/>
                                <text x="405" y="135" font-family="DM" font-size="18" font-weight="700" fill="#152747">72%</text>
                                </svg>
                                @break
                            @case(6)
                                <svg viewBox="0 0 560 204" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                                <rect x="0" y="0" width="560" height="204" rx="0" fill="#e2e9fc"/>
                                <rect x="53" y="22" width="454" height="233" rx="12" fill="#fff"/>
                                <rect x="53" y="22" width="94" height="230" rx="10" fill="#152747"/>
                                <text x="69" y="51" font-family="DM" font-size="15" font-weight="700" fill="#fff">AsterX</text>
                                <text x="69" y="85" font-family="DM" font-size="10" font-weight="700" fill="#fff">Ringkasan</text>
                                <text x="69" y="111" font-family="DM" font-size="10" font-weight="700" fill="#a8bcde">Aktivitas</text>
                                <text x="69" y="137" font-family="DM" font-size="10" font-weight="700" fill="#a8bcde">Laporan</text>
                                <text x="69" y="163" font-family="DM" font-size="10" font-weight="700" fill="#a8bcde">Pengaturan</text>
                                <text x="168" y="54" font-family="DM" font-size="18" font-weight="700" fill="#152747">Ringkasan</text>
                                <text x="410" y="52" font-family="DM" font-size="11" font-weight="700" fill="#152747">Bulan ini</text>
                                <rect x="165" y="70" width="193" height="127" rx="8" fill="#f1f6ff"/>
                                <text x="179" y="94" font-family="DM" font-size="11" font-weight="700" fill="#152747">Total transaksi</text>
                                <rect x="180" y="162" width="13" height="20" rx="4" fill="#8bb4ff"/>
                                <rect x="201" y="144" width="13" height="38" rx="4" fill="#31409b"/>
                                <rect x="222" y="151" width="13" height="31" rx="4" fill="#8bb4ff"/>
                                <rect x="243" y="134" width="13" height="48" rx="4" fill="#31409b"/>
                                <rect x="264" y="142" width="13" height="40" rx="4" fill="#8bb4ff"/>
                                <rect x="285" y="120" width="13" height="62" rx="4" fill="#31409b"/>
                                <rect x="306" y="128" width="13" height="54" rx="4" fill="#8bb4ff"/>
                                <rect x="327" y="106" width="13" height="76" rx="4" fill="#31409b"/>
                                <circle cx="424" cy="129" r="51" fill="#e2e9fc"/>
                                <circle cx="424" cy="129" r="41" fill="none" stroke="#31409b" stroke-width="20" stroke-dasharray="185 300" transform="rotate(-90 424 129)"/>
                                <circle cx="424" cy="129" r="31" fill="#fff"/>
                                <text x="405" y="135" font-family="DM" font-size="18" font-weight="700" fill="#152747">72%</text>
                                </svg>
                                @break
                        @endswitch
                    @endif
                </a>
                <div class="number">
                    {{ sprintf('%02d', $loop->iteration) }}
                    <span>{{ $srv->packages->count() ? $srv->packages->count().' paket tersedia' : 'Sesuai kebutuhan' }}</span>
                </div>
                <h2><a href="{{ route('services.show', $srv->slug) }}">{{ $srv->name }}</a></h2>
                <p>{{ $srv->short_description }}</p>
                @if(is_array($srv->features) && $srv->features)
                    <details><summary>Fitur utama</summary><ul>
                        @foreach(array_slice($srv->features, 0, 4) as $feat)
                            <li>{{ is_array($feat) ? ($feat['title'] ?? $feat['name'] ?? $feat['description'] ?? 'Fitur tambahan') : $feat }}</li>
                        @endforeach
                    </ul></details>
                @endif
                <div class="links">
                    <a class="cta" href="{{ route('services.show', $srv->slug) }}">Lihat detail</a>
                    <a href="{{ route('contact', ['service' => $srv->id]) }}">Konsultasi</a>
                </div>
            </article>
        @empty
            <p>Daftar layanan sedang diperbarui. Silakan hubungi kami untuk membahas proyek Anda.</p>
        @endforelse
    </section>
    <section class="tint">
        <div class="bound">
            <h2>Cara kami bekerja.</h2>
            <div class="gridset steps">
                <div class="line"><small>01</small><h3>Konsultasi</h3><p>Kita tentukan siapa pengguna website dan apa yang perlu mereka lakukan.</p></div>
                <div class="line"><small>02</small><h3>Desain</h3><p>Anda meninjau rancangan halaman dan mencoba alurnya.</p></div>
                <div class="line"><small>03</small><h3>Pengembangan</h3><p>Kami membangun fitur sesuai rancangan yang disepakati.</p></div>
                <div class="line"><small>04</small><h3>Peluncuran</h3><p>Kita uji bersama sebelum website tayang dan tim Anda mulai mengelolanya.</p></div>
            </div>
        </div>
    </section>
    <section class="end">
        <h2>Belum yakin harus mulai dari mana?</h2>
        <div class="links"><a class="cta" href="{{ route('contact') }}">Diskusikan proyek</a><a class="link" href="{{ route('pricing') }}">Lihat harga</a></div>
    </section>
</div>
@endsection
