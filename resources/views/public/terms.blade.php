@extends('layouts.public')

@section('title', 'Syarat & Ketentuan Layanan — AsterX Solution')
@section('meta_description', 'Ketentuan penggunaan layanan dan perjanjian kerja sama pengembangan perangkat lunak dengan AsterX Solution.')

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
        <h1>Syarat &amp; Ketentuan Layanan</h1>
        <p>Terakhir diperbarui: 1 Januari 2025</p>
    </div>
    <div class="reading">
        <aside class="desktop">
            <strong>Daftar isi</strong>
            <nav aria-label="Daftar isi">
                    <a href="#bagian-1"><span>01</span>Ruang Lingkup Layanan</a>
                    <a href="#bagian-2"><span>02</span>Penawaran Resmi & Scope of Work (SOW)</a>
                    <a href="#bagian-3"><span>03</span>Skema Pembayaran & Faktur</a>
                    <a href="#bagian-4"><span>04</span>Hak Kekayaan Intelektual (Intellectual Property)</a>
                    <a href="#bagian-5"><span>05</span>Garansi & Pemeliharaan</a>
                    <a href="#bagian-6"><span>06</span>Batasan Tanggung Jawab</a>
            </nav>
        </aside>
        <details>
            <summary>Daftar isi</summary>
            <nav aria-label="Daftar isi">
                    <a href="#bagian-1"><span>01</span>Ruang Lingkup Layanan</a>
                    <a href="#bagian-2"><span>02</span>Penawaran Resmi & Scope of Work (SOW)</a>
                    <a href="#bagian-3"><span>03</span>Skema Pembayaran & Faktur</a>
                    <a href="#bagian-4"><span>04</span>Hak Kekayaan Intelektual (Intellectual Property)</a>
                    <a href="#bagian-5"><span>05</span>Garansi & Pemeliharaan</a>
                    <a href="#bagian-6"><span>06</span>Batasan Tanggung Jawab</a>
            </nav>
        </details>
        <article>
            <section id="bagian-1">
            <h2>1. Ruang Lingkup Layanan</h2>
            <p>
                AsterX Solution menyediakan layanan jasa perancangan, konsultasi arsitektur, rekayasa kode backend & frontend, audit keamanan, serta pemeliharaan sistem web dan aplikasi berbasis kebutuhan klien.
            </p>
        </section>
<section id="bagian-2">
            <h2>2. Penawaran Resmi & Scope of Work (SOW)</h2>
            <p>
                Setiap proyek diikat oleh dokumen Quotation / Surat Perjanjian Kerja (SPK) resmi yang mencantumkan rincian deliverables, durasi pengerjaan, dan milestone yang telah disepakati bersama. Pekerjaan di luar ruang lingkup (out of scope) akan dikenakan penyesuaian biaya tambahan (Change Request).
            </p>
        </section>
<section id="bagian-3">
            <h2>3. Skema Pembayaran & Faktur</h2>
            <p>
                Pembayaran dilakukan dalam skema termin (misal: Down Payment 50%, Milestone 30%, Final Handover 20%) atau sesuai kesepakatan tertulis pada invoice yang diterbitkan. Proyek akan dimulai segera setelah konfirmasi pembayaran uang muka terverifikasi di sistem kami.
            </p>
        </section>
<section id="bagian-4">
            <h2>4. Hak Kekayaan Intelektual (Intellectual Property)</h2>
            <p>
                Setelah seluruh kewajiban pembayaran diselesaikan secara penuh oleh klien, seluruh hak kepemilikan kode sumber spesifik proyek, aset desain kustom, dan database diserahkan seutuhnya kepada klien. AsterX Solution berhak menampilkan karya tersebut sebagai portofolio publik, kecuali disepakati lain dalam perjanjian NDA privat.
            </p>
        </section>
<section id="bagian-5">
            <h2>5. Garansi & Pemeliharaan</h2>
            <p>
                Kami memberikan masa garansi perbaikan bug secara gratis selama 30 hingga 90 hari kalender terhitung sejak serah terima proyek selesai (UAT disetujui). Garansi mencakup perbaikan kesalahan kode yang ada di dalam spesifikasi awal.
            </p>
        </section>
<section id="bagian-6">
            <h2>6. Batasan Tanggung Jawab</h2>
            <p>
                AsterX Solution tidak bertanggung jawab atas kerugian tidak langsung yang disebabkan oleh kelalaian pengelolaan kredensial oleh klien, perubahan API sepihak dari pihak ketiga (misal: payment gateway, social media login), atau bencana force majeure.
            </p>
        </section>

            <div class="end">
                <a href="{{ route('privacy-policy') }}">Kebijakan Privasi</a>
                <a href="#awal">Kembali ke atas ↑</a>
            </div>
        </article>
    </div>
</div>
@endsection
