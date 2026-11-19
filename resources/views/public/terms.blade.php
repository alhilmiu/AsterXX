@extends('layouts.public')

@section('title', 'Syarat & Ketentuan Layanan — AsterX Solution')
@section('meta_description', 'Ketentuan penggunaan layanan dan perjanjian kerja sama pengembangan perangkat lunak dengan AsterX Solution.')

@section('content')
<div class="space-y-12 py-12 md:py-20 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="space-y-4 pt-12 border-b border-slate-800 pb-8">
        <span class="text-xs font-semibold text-blue-400 uppercase tracking-wider">Perjanjian Kerja Sama</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white">Syarat & Ketentuan Layanan (Terms of Service)</h1>
        <p class="text-xs text-slate-400">Terakhir diperbarui: 1 Januari 2025</p>
    </div>

    <div class="prose prose-invert prose-slate max-w-none text-slate-300 text-sm sm:text-base leading-relaxed space-y-8">
        <section class="space-y-3">
            <h2 class="text-xl font-bold text-white">1. Ruang Lingkup Layanan</h2>
            <p>
                AsterX Solution menyediakan layanan jasa perancangan, konsultasi arsitektur, rekayasa kode backend & frontend, audit keamanan, serta pemeliharaan sistem web dan aplikasi berbasis kebutuhan klien.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-white">2. Penawaran Resmi & Scope of Work (SOW)</h2>
            <p>
                Setiap proyek diikat oleh dokumen Quotation / Surat Perjanjian Kerja (SPK) resmi yang mencantumkan rincian deliverables, durasi pengerjaan, dan milestone yang telah disepakati bersama. Pekerjaan di luar ruang lingkup (out of scope) akan dikenakan penyesuaian biaya tambahan (Change Request).
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-white">3. Skema Pembayaran & Faktur</h2>
            <p>
                Pembayaran dilakukan dalam skema termin (misal: Down Payment 50%, Milestone 30%, Final Handover 20%) atau sesuai kesepakatan tertulis pada invoice yang diterbitkan. Proyek akan dimulai segera setelah konfirmasi pembayaran uang muka terverifikasi di sistem kami.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-white">4. Hak Kekayaan Intelektual (Intellectual Property)</h2>
            <p>
                Setelah seluruh kewajiban pembayaran diselesaikan secara penuh oleh klien, seluruh hak kepemilikan kode sumber spesifik proyek, aset desain kustom, dan database diserahkan seutuhnya kepada klien. AsterX Solution berhak menampilkan karya tersebut sebagai portofolio publik, kecuali disepakati lain dalam perjanjian NDA privat.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-white">5. Garansi & Pemeliharaan</h2>
            <p>
                Kami memberikan masa garansi perbaikan bug secara gratis selama 30 hingga 90 hari kalender terhitung sejak serah terima proyek selesai (UAT disetujui). Garansi mencakup perbaikan kesalahan kode yang ada di dalam spesifikasi awal.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-white">6. Batasan Tanggung Jawab</h2>
            <p>
                AsterX Solution tidak bertanggung jawab atas kerugian tidak langsung yang disebabkan oleh kelalaian pengelolaan kredensial oleh klien, perubahan API sepihak dari pihak ketiga (misal: payment gateway, social media login), atau bencana force majeure.
            </p>
        </section>
    </div>
</div>
@endsection
