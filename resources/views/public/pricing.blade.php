@extends('layouts.public')
@section('title', 'Harga & Paket — AsterX Solution')
@section('meta_description', 'Bandingkan biaya pembuatan website dan sistem digital, fitur setiap paket, dan pilihan penawaran khusus AsterX Solution.')

@push('head')
<style>
.ax-price {color:#102241;overflow-wrap:anywhere}
.ax-price .lead,.ax-price .close-price {text-align:center;background:linear-gradient(white,#eaf2ff);padding:clamp(122px,10vw,160px) 6% 48px}
.ax-price .label {font-weight:700;color:#214dc4;font-size:15px}
.ax-price h1 {font-size:clamp(36px,4.7vw,70px);letter-spacing:-.055em;line-height:1.12;margin:14px auto;text-wrap:balance}
.ax-price p,.ax-price li {color:#495c72;line-height:1.6}
.ax-price .lead p {font-size:18px;max-width:640px;margin:auto;text-wrap:balance}
.ax-price .list {width:87%;max-width:1160px;margin:44px auto 72px}
.ax-price details {border-bottom:1px solid #d6e1f2}
.ax-price summary {display:flex;align-items:center;gap:22px;cursor:pointer;list-style:none;padding:26px 0}
.ax-price summary::-webkit-details-marker {display:none}
.ax-price summary:after {content:'+';display:grid;place-items:center;width:38px;height:38px;flex:none;background:#edf4ff;color:#214dc4;font:24px/1 DM;border-radius:50%}
.ax-price details[open] summary:after {content:'−';background:#102241;color:white}
.ax-price summary strong {font:700 clamp(19px,1.8vw,26px)/1.3 Manrope,sans-serif;letter-spacing:-.035em;flex:1}
.ax-price summary:hover strong {color:#214dc4}
.ax-price .count {color:#526680;font-size:14px}
.ax-price .plans,.ax-price .terms {display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:20px;margin:24px 0}
.ax-price article {border-radius:20px;border:1px solid #d3e0f1;padding:clamp(22px,2vw,32px);display:flex;flex-direction:column;background:linear-gradient(#f2f7ff,white 54%)}
.ax-price .best {background:linear-gradient(135deg,#102241,#173978);color:white;border-color:transparent}
.ax-price .best :is(p,li,small) {color:#dfebff}
.ax-price .cap {display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:22px}
.ax-price .bars {display:flex;align-items:end;gap:4px;height:28px}
.ax-price .bars i {background:#2856cb;border-radius:3px;width:8px;height:12px}
.ax-price .bars i:nth-child(2) {height:20px;opacity:.7}
.ax-price .bars i:nth-child(3) {height:28px;opacity:.45}
.ax-price .best i {background:#8be8ff}
.ax-price .cap b {font-size:13px;color:#a4ebff}
.ax-price h3 {font-size:23px;line-height:1.25;margin-bottom:8px}
.ax-price small {display:block;color:#526680;margin-top:22px;font-size:14px}
.ax-price .amount {font:700 clamp(25px,2.25vw,35px)/1.25 Manrope,sans-serif;letter-spacing:-.04em;margin:4px 0 20px}
.ax-price ul {border-top:1px solid #94aaca66;padding:18px 0 0;display:grid;gap:10px;list-style:none}
.ax-price li {display:flex;gap:13px;font-size:15px}
.ax-price li:before {content:'';width:6px;height:11px;border:solid #2856cb;border-width:0 2px 2px 0;transform:rotate(45deg);flex:none;margin:5px 2px}
.ax-price .best li:before {border-color:#89e5ff}
.ax-price .action {margin-top:auto;padding-top:26px}
.ax-price .pick {border-radius:40px;display:block;background:#214dc4;color:white;font-weight:700;text-align:center;padding:13px 18px}
.ax-price .best .pick {background:white;color:#102241}
.ax-price .pick:hover {background:#cfe4ff;color:#102241}
.ax-price .more {display:inline-block;color:#214dc4;font-weight:700;margin-bottom:32px;text-decoration:underline;text-underline-offset:5px}
.ax-price .terms {margin-top:64px;gap:32px}
.ax-price .terms h3 {font-size:19px}
.ax-price .close-price {padding:28px 6% 66px}
.ax-price .close-price h2 {font-size:clamp(30px,3.2vw,48px);line-height:1.18;margin-bottom:16px}
.ax-price .close-price .pick {display:inline-block;margin-top:22px;padding-inline:26px}
@media(max-width:760px){
.ax-price .list {margin:18px auto 36px}
.ax-price .lead {padding:110px 6% 34px}
.ax-price .lead p {font-size:16px}
.ax-price summary {gap:12px;padding:21px 0}
.ax-price summary:after {width:32px;height:32px}
.ax-price .count {display:none}
.ax-price .terms {margin-top:40px;gap:22px}
}
@media(min-width:1080px){.ax-price article p{min-height:3.2em}}
</style>
@endpush

@section('content')
<div class="ax-price">
    <div class="lead">
        <span class="label">Harga &amp; paket</span>
        <h1>Berapa biaya proyek Anda?</h1>
        <p>Biaya pembuatan mengikuti fitur dan lingkup proyek. Biaya domain dan hosting dihitung terpisah.</p>
    </div>
    <div class="list">
        @forelse($services->filter(fn ($service) => $service->packages->isNotEmpty()) as $srv)
            <details id="service-{{ $srv->id }}" @if($loop->first) open @endif>
                <summary>
                    <span class="label">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <strong>{{ $srv->name }}</strong>
                    <span class="count">{{ $srv->packages->count() }} paket</span>
                </summary>
                <p>{{ $srv->short_description }}</p>
                <div class="plans">
                    @foreach($srv->packages as $pkg)
                        <article class="{{ $pkg->is_featured ? 'best' : '' }}">
                            <div class="cap">
                                <span class="bars" aria-hidden="true"><i></i><i></i><i></i></span>
                                @if($pkg->is_featured)
                                    <b>Rekomendasi AsterX</b>
                                @endif
                            </div>
                            <h3>{{ $pkg->name }}</h3>
                            <p>{{ $pkg->description }}</p>
                            <small>{{ (!is_numeric($pkg->price) || (float) $pkg->price <= 0) ? 'Biaya proyek' : ($pkg->pricing_type?->label() ?? 'Harga paket') }}</small>
                            <div class="amount">
                                @if(!is_numeric($pkg->price) || (float) $pkg->price <= 0)
                                    Minta penawaran
                                @else
                                    Rp{{ number_format($pkg->price, 0, ',', '.') }}
                                @endif
                            </div>
                            @if(is_array($pkg->features) && $pkg->features)
                                <ul>
                                    @foreach($pkg->features as $item)
                                        <li>{{ is_array($item) ? ($item['name'] ?? $item['title'] ?? $item['description'] ?? json_encode($item)) : $item }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            <div class="action">
                                <a class="pick" href="{{ route('contact', ['service' => $srv->id, 'package' => $pkg->id]) }}" aria-label="Pilih paket {{ $pkg->name }}">Pilih paket</a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <a class="more" href="{{ route('services.show', $srv->slug) }}">Lihat detail layanan</a>
            </details>
        @empty
            <p>Ceritakan kebutuhan Anda agar kami bisa memperkirakan biaya dan waktu pengerjaan.</p>
        @endforelse
        <section class="terms" aria-label="Ketentuan proyek">
            <div><h3>Dokumentasi &amp; kode sumber</h3><p>Hak kepemilikan penuh atas kode sumber diserahkan kepada Anda setelah pelunasan.</p></div>
            <div><h3>Garansi perbaikan</h3><p>Perbaikan bug tanpa biaya tambahan selama masa garansi 30–90 hari setelah peluncuran.</p></div>
            <div><h3>Pembayaran bertahap</h3><p>Uang muka, pembayaran sesuai progres, dan pelunasan saat serah terima tercatat dalam faktur.</p></div>
        </section>
    </div>
    <section class="close-price">
        <h2>Perlu penawaran resmi?</h2>
        <p>Kami bisa menyiapkan proposal PDF berisi biaya, jadwal, dan ruang lingkup pekerjaan.</p>
        <a class="pick" href="{{ route('contact') }}">Minta penawaran</a>
    </section>
</div>
@endsection
