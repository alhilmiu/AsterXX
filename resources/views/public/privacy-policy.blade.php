@extends('layouts.public')

@section('title', 'Kebijakan Privasi — AsterX Solution')
@section('meta_description', 'Kebijakan privasi dan komitmen perlindungan kerahasiaan data pengguna serta klien AsterX Solution.')

@push('head')
<style>
.ax-doc {background:white;color:#102241;overflow-wrap:anywhere}
.ax-doc .title {padding:calc(clamp(66px,10.5vh,88px) + 26px) 6% 32px;text-align:center;background:linear-gradient(white,#eaf3ff)}
.ax-doc .title a {color:#214dc4;font-weight:700;font-size:15px}
.ax-doc h1 {font:700 clamp(36px,4.2vw,62px)/1.13 Manrope,sans-serif;letter-spacing:-.05em;margin:12px 0;text-wrap:balance}
.ax-doc .title p {font-size:14px;color:#526680}
.ax-doc .reading {display:grid;grid-template-columns:29% minmax(0,1fr);gap:7%;max-width:1110px;width:86%;margin:auto;padding:44px 0 64px;align-items:start}
.ax-doc .desktop {position:sticky;top:106px;max-height:calc(100vh - 132px);overflow:auto}
.ax-doc .desktop strong,.ax-doc summary {font-weight:700;font-size:17px}
.ax-doc nav {margin-top:14px;border-left:1px solid #dce5f1}
.ax-doc nav a {display:flex;padding:9px 12px;gap:12px;font-size:15px;line-height:1.45;color:#415572}
.ax-doc nav span {color:#214dc4;font-weight:700}
.ax-doc nav a:hover,.ax-doc nav a:focus-visible {background:#eef5ff;color:#1745aa}
.ax-doc section+section {margin-top:28px;padding-top:28px;border-top:1px solid #dce5f1}
.ax-doc h2 {font:700 clamp(22px,2vw,28px)/1.28 Manrope,sans-serif;letter-spacing:-.035em;margin-bottom:12px}
.ax-doc section:target h2 {color:#214dc4}
.ax-doc section {scroll-margin-top:8px}
.ax-doc section p,.ax-doc li {font-size:17px;line-height:1.75;color:#435671}
.ax-doc ul {list-style:disc;padding-left:23px;margin-top:12px}
.ax-doc li+li {margin-top:6px}
.ax-doc li::marker {color:#214dc4}
.ax-doc article a {color:#214dc4;text-decoration:underline;text-underline-offset:4px}
.ax-doc .end {display:flex;flex-wrap:wrap;gap:16px 24px;margin-top:32px;font-weight:700}
.ax-doc details {display:none}
@media(max-width:1023px){.ax-doc .title {padding-top:102px}}
@media(max-width:860px){
.ax-doc .desktop {display:none}
.ax-doc .reading {display:block;width:87%;padding:24px 0 48px}
.ax-doc details {display:block;background:#f3f7fe;border-radius:14px;padding:14px 16px;margin-bottom:28px}
.ax-doc summary {cursor:pointer}
.ax-doc section p,.ax-doc li {font-size:16px}
.ax-doc h1 {font-size:clamp(32px,8vw,42px)}
.ax-doc .title {padding-bottom:24px}
}
</style>
@endpush

@section('content')
<div class="ax-doc" id="awal">
    <div class="title">
        <a href="{{ route('home') }}">AsterX Solution</a>
        <h1>Kebijakan Privasi</h1>
        <p>Terakhir diperbarui: 1 Januari 2025</p>
    </div>
    <div class="reading">
        <aside class="desktop">
            <strong>Daftar isi</strong>
            <nav aria-label="Daftar isi">
                    <a href="#bagian-1"><span>01</span>Pendahuluan</a>
                    <a href="#bagian-2"><span>02</span>Informasi yang Kami Kumpulkan</a>
                    <a href="#bagian-3"><span>03</span>Penggunaan Informasi</a>
                    <a href="#bagian-4"><span>04</span>Kerahasiaan & Non-Disclosure (NDA)</a>
                    <a href="#bagian-5"><span>05</span>Keamanan Sistem Data</a>
                    <a href="#bagian-6"><span>06</span>Hubungi Kami</a>
            </nav>
        </aside>
        <details>
            <summary>Daftar isi</summary>
            <nav aria-label="Daftar isi">
                    <a href="#bagian-1"><span>01</span>Pendahuluan</a>
                    <a href="#bagian-2"><span>02</span>Informasi yang Kami Kumpulkan</a>
                    <a href="#bagian-3"><span>03</span>Penggunaan Informasi</a>
                    <a href="#bagian-4"><span>04</span>Kerahasiaan & Non-Disclosure (NDA)</a>
                    <a href="#bagian-5"><span>05</span>Keamanan Sistem Data</a>
                    <a href="#bagian-6"><span>06</span>Hubungi Kami</a>
            </nav>
        </details>
        <article>
            <section id="bagian-1">
            <h2>1. Pendahuluan</h2>
            <p>
                AsterX Solution ("kami") sangat menghargai privasi dan keamanan data setiap pengunjung situs dan klien kami. Dokumen ini menjelaskan bagaimana kami mengumpulkan, menggunakan, menyimpan, dan melindungi informasi pribadi yang Anda berikan melalui situs web resmi kami dan sistem CRM/ERP kami.
            </p>
        </section>
<section id="bagian-2">
            <h2>2. Informasi yang Kami Kumpulkan</h2>
            <p>Kami dapat mengumpulkan data yang Anda berikan secara sukarela ketika mengisi formulir konsultasi atau menggunakan layanan kami, mencakup:</p>
            <ul>
                <li>Nama lengkap dan informasi kontak (email, nomor WhatsApp/telepon).</li>
                <li>Nama perusahaan, industri, dan estimasi anggaran proyek.</li>
                <li>Rincian teknis kebutuhan software, dokumen spesifikasi (SRS), dan materi brief proyek.</li>
                <li>Data transaksi pembayaran, nomor faktur, dan bukti transfer.</li>
            </ul>
        </section>
<section id="bagian-3">
            <h2>3. Penggunaan Informasi</h2>
            <p>Data yang dikumpulkan hanya digunakan untuk tujuan sah operasional kami, antara lain:</p>
            <ul>
                <li>Merumuskan proposal, estimasi timeline, dan penawaran harga (Quotation).</li>
                <li>Menghubungi Anda kembali terkait konsultasi teknis yang diajukan.</li>
                <li>Pengelolaan proyek pada dashboard klien, penerbitan invoice, dan verifikasi pembayaran.</li>
                <li>Peningkatan kualitas layanan dan keamanan sistem dari ancaman siber.</li>
            </ul>
        </section>
<section id="bagian-4">
            <h2>4. Kerahasiaan & Non-Disclosure (NDA)</h2>
            <p>
                Kami tidak pernah menjual, menyewakan, atau membagikan data identitas maupun materi kekayaan intelektual (IP) proyek Anda kepada pihak ketiga. Untuk proyek enterprise, kami siap menandatangani Perjanjian Kerahasiaan (Non-Disclosure Agreement / NDA) sebelum fase audit teknis dimulai.
            </p>
        </section>
<section id="bagian-5">
            <h2>5. Keamanan Sistem Data</h2>
            <p>
                Kami menerapkan standar enkripsi TLS/SSL modern, hashing kata sandi kuat (Argon2id/Bcrypt), dan arsitektur database terproteksi guna mencegah akses yang tidak sah ke dalam server kami.
            </p>
        </section>
<section id="bagian-6">
            <h2>6. Hubungi Kami</h2>
            <p>
                Apabila Anda memiliki pertanyaan atau permohonan penghapusan data pribadi Anda dari database kami, silakan hubungi tim data protection kami melalui menu <a href="{{ route('contact') }}">Kontak</a>.
            </p>
        </section>

            <div class="end">
                <a href="{{ route('terms') }}">Syarat &amp; Ketentuan</a>
                <a href="#awal">Kembali ke atas ↑</a>
            </div>
        </article>
    </div>
</div>
@endsection
