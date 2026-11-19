@extends('layouts.public')

@section('title', 'Kebijakan Privasi — AsterX Solution')
@section('meta_description', 'Kebijakan privasi dan komitmen perlindungan kerahasiaan data pengguna serta klien AsterX Solution.')

@section('content')
<div class="space-y-12 py-12 md:py-20 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="space-y-4 pt-12 border-b border-slate-800 pb-8">
        <span class="text-xs font-semibold text-blue-400 uppercase tracking-wider">Legalitas & Kepatuhan</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white">Kebijakan Privasi (Privacy Policy)</h1>
        <p class="text-xs text-slate-400">Terakhir diperbarui: 1 Januari 2025</p>
    </div>

    <div class="prose prose-invert prose-slate max-w-none text-slate-300 text-sm sm:text-base leading-relaxed space-y-8">
        <section class="space-y-3">
            <h2 class="text-xl font-bold text-white">1. Pendahuluan</h2>
            <p>
                AsterX Solution ("kami") sangat menghargai privasi dan keamanan data setiap pengunjung situs dan klien kami. Dokumen ini menjelaskan bagaimana kami mengumpulkan, menggunakan, menyimpan, dan melindungi informasi pribadi yang Anda berikan melalui situs web resmi kami dan sistem CRM/ERP kami.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-white">2. Informasi yang Kami Kumpulkan</h2>
            <p>Kami dapat mengumpulkan data yang Anda berikan secara sukarela ketika mengisi formulir konsultasi atau menggunakan layanan kami, mencakup:</p>
            <ul class="list-disc pl-5 space-y-1.5 text-slate-300">
                <li>Nama lengkap dan informasi kontak (email, nomor WhatsApp/telepon).</li>
                <li>Nama perusahaan, industri, dan estimasi anggaran proyek.</li>
                <li>Rincian teknis kebutuhan software, dokumen spesifikasi (SRS), dan materi brief proyek.</li>
                <li>Data transaksi pembayaran, nomor faktur, dan bukti transfer.</li>
            </ul>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-white">3. Penggunaan Informasi</h2>
            <p>Data yang dikumpulkan hanya digunakan untuk tujuan sah operasional kami, antara lain:</p>
            <ul class="list-disc pl-5 space-y-1.5 text-slate-300">
                <li>Merumuskan proposal, estimasi timeline, dan penawaran harga (Quotation).</li>
                <li>Menghubungi Anda kembali terkait konsultasi teknis yang diajukan.</li>
                <li>Pengelolaan proyek pada dashboard klien, penerbitan invoice, dan verifikasi pembayaran.</li>
                <li>Peningkatan kualitas layanan dan keamanan sistem dari ancaman siber.</li>
            </ul>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-white">4. Kerahasiaan & Non-Disclosure (NDA)</h2>
            <p>
                Kami tidak pernah menjual, menyewakan, atau membagikan data identitas maupun materi kekayaan intelektual (IP) proyek Anda kepada pihak ketiga. Untuk proyek enterprise, kami siap menandatangani Perjanjian Kerahasiaan (Non-Disclosure Agreement / NDA) sebelum fase audit teknis dimulai.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-white">5. Keamanan Sistem Data</h2>
            <p>
                Kami menerapkan standar enkripsi TLS/SSL modern, hashing kata sandi kuat (Argon2id/Bcrypt), dan arsitektur database terproteksi guna mencegah akses yang tidak sah ke dalam server kami.
            </p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-bold text-white">6. Hubungi Kami</h2>
            <p>
                Apabila Anda memiliki pertanyaan atau permohonan penghapusan data pribadi Anda dari database kami, silakan hubungi tim data protection kami melalui menu <a href="{{ route('contact') }}" class="text-blue-400 underline">Kontak</a>.
            </p>
        </section>
    </div>
</div>
@endsection
