@extends('layouts.public')
@section('title', 'Kontak & Konsultasi — AsterX Solution')
@section('meta_description', 'Diskusikan rencana website atau sistem bisnis Anda bersama AsterX Solution.')

@push('head')
<style>
.ax-talk {padding:calc(clamp(66px,10.5vh,88px) + 34px) 0 64px;background:linear-gradient(155deg,#fff,#eff5ff 48%,#dae9ff);color:#102241;overflow-wrap:anywhere}
.ax-talk .layout {width:87%;max-width:1160px;margin:auto;display:grid;grid-template-columns:37% 1fr;gap:6%;align-items:start}
.ax-talk .intro {position:relative;padding-top:18px}
.ax-talk h1 {font-size:clamp(42px,4.3vw,65px);line-height:1.08;letter-spacing:-.055em;margin:18px 0}
.ax-talk p {color:#495c72;line-height:1.65}
.ax-talk .label,.ax-talk a {color:#214dc4;font-weight:700}
.ax-talk a:hover {text-decoration:underline}
.ax-talk .channels {display:flex;flex-direction:column;gap:13px;align-items:flex-start;margin-top:24px}
.ax-talk .brand {margin-top:34px;width:95px;transform:rotate(-10deg)}
.ax-talk form {background:white;border:1px solid #dae4f5;border-radius:24px;padding:clamp(22px,3vw,40px);min-width:0;box-shadow:0 12px 44px #10224108}
.ax-talk h2 {font-size:26px;letter-spacing:-.04em}
.ax-talk .fields {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;margin:22px 0}
.ax-talk label {display:block;font-size:15px;font-weight:700;min-width:0}
.ax-talk .wide {grid-column:1/-1}
.ax-talk :is(input,textarea,select) {display:block;width:100%;min-width:0;border:1px solid #cdd9eb;background:#fafcff;border-radius:11px;padding:11px 13px;color:#102241;font:400 16px/1.45 DM,sans-serif;margin-top:7px;text-overflow:ellipsis}
.ax-talk :is(input,textarea,select):focus {outline:3px solid #dae7ff;border-color:#214dc4}
.ax-talk select:disabled {color:#627389;background:#f1f5fa}
.ax-talk button {background:#214dc4;border-radius:32px;padding:13px 22px;color:white;font-weight:700;display:flex;gap:16px;align-items:center;justify-content:center;cursor:pointer}
.ax-talk button:hover {background:#102241}
.ax-talk .notice {padding:14px 16px;border-radius:12px;color:#12583e;background:#e6f8f1;margin-bottom:18px}
.ax-talk .problem {color:#962338;background:#fff1f1}
.ax-talk .help {font-size:14px;margin-top:5px}
@media(max-width:960px){
.ax-talk {padding:104px 0 46px}
.ax-talk .layout {grid-template-columns:1fr;gap:26px;max-width:670px}
.ax-talk .intro {padding:0}
.ax-talk .brand {display:none}
.ax-talk .channels {flex-direction:row;flex-wrap:wrap;margin-top:15px}
}
@media(max-width:600px){
.ax-talk .layout {width:90%}
.ax-talk h1 {font-size:38px;margin:12px 0}
.ax-talk .fields {grid-template-columns:1fr;gap:15px}
.ax-talk form {padding:20px 16px;border-radius:18px}
.ax-talk button {width:100%}
}
</style>
@endpush

@section('content')
@php
    $email = \App\Models\SiteSetting::get('company_email');
    $phone = \App\Models\SiteSetting::get('company_phone');
    $wa = preg_replace('/\D/', '', (string) \App\Models\SiteSetting::get('whatsapp_number'));
    if (str_starts_with($wa, '0')) {
        $wa = '62' . substr($wa, 1);
    }
    $serviceId = old('service_interest_id', request()->query('service'));
    $packageId = old('package_id', request()->query('package'));
    $selected = $services->first(fn ($s) => is_scalar($serviceId) && (string) $s->id === (string) $serviceId);
    $chosen = $selected?->packages->first(fn ($p) => is_scalar($packageId) && (string) $p->id === (string) $packageId);
    $values = fn ($key) => is_scalar(old($key)) ? old($key) : '';
@endphp
<div class="ax-talk">
    <div class="layout">
        <div class="intro">
            <span class="label">Kontak AsterX</span>
            <h1>Ceritakan ide Anda.</h1>
            <p>Mulai dari masalah yang ingin Anda selesaikan. Kami akan membantu menentukan fitur, waktu pengerjaan, dan perkiraan biaya.</p>
            <div class="channels">
                @if($wa)
                    <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener noreferrer">Chat WhatsApp ↗</a>
                @endif
                @if($email)
                    <a href="mailto:{{ $email }}">{{ $email }}</a>
                @endif
                @if($phone)
                    <a href="tel:{{ $phone }}">{{ $phone }}</a>
                @endif
                <a href="{{ route('pricing') }}">Lihat pilihan harga</a>
            </div>
            <img class="brand" src="{{ asset('soft09/favicon.png') }}" alt="">
        </div>
        <form action="{{ route('contact.submit') }}" method="POST">
            @csrf
            @if(session('success'))
                <div class="notice" role="status">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="notice problem" role="alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @elseif(($serviceId && !$selected) || ($packageId && !$chosen))
                <div class="notice problem">Pilihan dari tautan tidak tersedia. Silakan pilih ulang.</div>
            @endif
            <h2>Konsultasi proyek</h2>
            <p class="help">Kolom bertanda * wajib diisi.</p>
            <div class="fields">
                <label>Nama lengkap *
                    <input name="name" autocomplete="name" maxlength="150" required value="{{ $values('name') }}">
                </label>
                <label>Nomor HP / WhatsApp *
                    <input type="tel" name="phone" autocomplete="tel" maxlength="40" required value="{{ $values('phone') }}" placeholder="08xxxxxxxxxx">
                </label>
                <label>Email
                    <input type="email" name="email" autocomplete="email" maxlength="190" value="{{ $values('email') }}">
                </label>
                <label>Perusahaan
                    <input name="company" autocomplete="organization" maxlength="190" value="{{ $values('company') }}">
                </label>
                <label class="wide">Layanan
                    <select name="service_interest_id" id="ax-service">
                        <option value="">Saya masih ingin berdiskusi</option>
                        @foreach($services as $srv)
                            <option value="{{ $srv->id }}" @selected($selected?->id === $srv->id)>{{ $srv->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Paket
                    <select name="package_id" id="ax-package">
                        <option value="">Belum menentukan</option>
                        @foreach($services as $srv)
                            @foreach($srv->packages as $pkg)
                                <option data-service="{{ $srv->id }}" value="{{ $pkg->id }}" @selected($chosen?->id === $pkg->id)>{{ $pkg->name }}</option>
                            @endforeach
                        @endforeach
                    </select>
                </label>
                <label>Anggaran
                    <input name="budget_range" maxlength="100" value="{{ $values('budget_range') }}" placeholder="Contoh Rp5–10 juta">
                </label>
                <label class="wide">Kebutuhan proyek *
                    <textarea name="message" rows="4" required placeholder="Apa yang ingin Anda permudah dalam bisnis Anda?">{{ $values('message') }}</textarea>
                </label>
            </div>
            <button type="submit">Kirim konsultasi <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 17 17 3M3 3h14v14"/></svg></button>
        </form>
    </div>
</div>
<script>
(() => {
    const service = document.getElementById('ax-service');
    const packages = document.getElementById('ax-package');
    const choices = Array.from(packages.options).slice(1);
    function refresh(keep) {
        const previous = keep ? packages.value : '';
        const list = choices.filter(option => option.dataset.service === service.value);
        const label = !service.value ? 'Pilih layanan dahulu' : list.length ? 'Belum menentukan' : 'Sesuai kebutuhan';
        packages.replaceChildren(new Option(label, ''), ...list);
        packages.value = list.some(option => option.value === previous) ? previous : '';
        packages.disabled = list.length === 0;
    }
    service.addEventListener('change', () => refresh(false));
    refresh(true);
})();
</script>
@endsection
