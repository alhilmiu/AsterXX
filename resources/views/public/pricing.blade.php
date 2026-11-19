@extends('layouts.public')

@section('title', 'Transparansi Harga & Paket — AsterX Solution')
@section('meta_description', 'Pilihan paket pengembangan website, aplikasi web, dan enterprise software dengan estimasi biaya transparan tanpa biaya tersembunyi.')

@section('content')
<div class="space-y-24 py-12 md:py-20">
    <!-- Header Hero -->
    <section class="relative pt-16 pb-8 overflow-hidden text-center">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-blue-900/20 via-navy-950 to-navy-950 -z-10"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-semibold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                Transparan & Berorientasi Hasil
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                Investasi Teknologi <span class="bg-gradient-to-r from-blue-400 to-indigo-300 bg-clip-text text-transparent">Jelas & Terukur</span>
            </h1>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto leading-relaxed">
                Kami memberikan kejelasan estimasi biaya dan cakupan deliverables sejak awal, tanpa biaya tersembunyi atau penggelembungan spesifikasi.
            </p>
        </div>
    </section>

    <!-- Services & Packages Breakdown -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        @forelse($services as $srv)
            @if($srv->packages->isNotEmpty())
                <div class="space-y-8">
                    <div class="border-b border-slate-800 pb-4 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            <span class="text-xs font-semibold text-blue-400 uppercase tracking-wider">Kategori Layanan</span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">{{ $srv->name }}</h2>
                            <p class="text-xs sm:text-sm text-slate-400 mt-1 max-w-2xl">{{ $srv->short_description }}</p>
                        </div>
                        <a href="{{ route('services.show', $srv->slug) }}" class="text-xs font-semibold text-blue-400 hover:text-blue-300 shrink-0">
                            Rincian Fitur Teknis &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($srv->packages as $pkg)
                            <div class="relative flex flex-col justify-between p-8 rounded-3xl bg-slate-900/60 border {{ $pkg->is_featured ? 'border-blue-500 ring-1 ring-blue-500/50 bg-slate-900/90' : 'border-slate-800/90' }} space-y-8 shadow-xl">
                                @if($pkg->is_featured)
                                    <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-3.5 py-1 rounded-full bg-blue-600 text-white text-[11px] font-bold tracking-wider uppercase shadow-md shadow-blue-600/40">
                                        Rekomendasi Utama
                                    </div>
                                @endif

                                <div class="space-y-6">
                                    <div>
                                        <h3 class="text-xl font-bold text-white">{{ $pkg->name }}</h3>
                                        <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">{{ $pkg->description }}</p>
                                    </div>

                                    <div class="pt-4 border-t border-slate-800">
                                        <div class="flex items-baseline gap-1.5">
                                            <span class="text-sm text-slate-400 font-semibold">Rp</span>
                                            <span class="text-3xl sm:text-4xl font-extrabold text-white">{{ number_format($pkg->price, 0, ',', '.') }}</span>
                                        </div>
                                        <span class="text-[11px] text-slate-500 uppercase tracking-wider font-semibold">
                                            {{ $pkg->pricing_type?->label() ?? 'One-time Project' }}
                                        </span>
                                    </div>

                                    @if(!empty($pkg->features) && is_array($pkg->features))
                                        <div class="pt-4 border-t border-slate-800 space-y-3">
                                            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Fitur Termasuk:</span>
                                            <ul class="space-y-2.5">
                                                @foreach($pkg->features as $item)
                                                    <li class="flex items-start gap-2.5 text-xs text-slate-300">
                                                        <svg class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        <span>{{ is_array($item) ? ($item['name'] ?? json_encode($item)) : $item }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>

                                <div class="pt-6 border-t border-slate-800">
                                    <a href="{{ route('contact') }}?service={{ $srv->id }}&package={{ $pkg->id }}" class="w-full {{ $pkg->is_featured ? 'btn-primary' : 'btn-secondary' }} py-3 text-xs text-center block font-semibold">
                                        Pilih Paket {{ $pkg->name }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @empty
            <div class="py-16 text-center rounded-2xl bg-slate-900/40 border border-slate-800 text-slate-400">
                <p class="text-base text-slate-300 font-semibold">Informasi paket harga sedang diperbarui oleh administrator.</p>
                <p class="text-xs text-slate-500 mt-1">Silakan ajukan permintaan quotation khusus untuk mendapatkan estimasi instan.</p>
                <a href="{{ route('contact') }}" class="btn-primary mt-6 inline-flex text-xs">Minta Penawaran Kustom</a>
            </div>
        @endforelse
    </section>

    <!-- Value Guarantee Banner -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="p-8 md:p-12 rounded-3xl bg-slate-900/60 border border-slate-800/80 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h4 class="text-base font-bold text-white">Dokumentasi & Source Code</h4>
                <p class="text-xs text-slate-400 leading-relaxed">Kepemilikan penuh kode sumber (Full Intellectual Property) diserahkan kepada klien setelah pelunasan.</p>
            </div>

            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h4 class="text-base font-bold text-white">Garansi Bug & Error</h4>
                <p class="text-xs text-slate-400 leading-relaxed">Dukungan perbaikan bug tanpa biaya tambahan selama periode garansi 30–90 hari pasca rilis resmi.</p>
            </div>

            <div class="space-y-2">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h4 class="text-base font-bold text-white">Sistem Pembayaran Bertahap</h4>
                <p class="text-xs text-slate-400 leading-relaxed">Fleksibilitas termin (DP, Milestone Progress, Handover) yang aman dan tercatat di sistem Invoice kami.</p>
            </div>
        </div>
    </section>

    <!-- Pricing Consultation CTA -->
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
        <h3 class="text-3xl font-extrabold text-white">Memerlukan Proposal Resmi / Quotation PDF?</h3>
        <p class="text-slate-400 text-sm max-w-lg mx-auto">
            Tim Account Executive kami dapat menerbitkan dokumen penawaran resmi lengkap dengan timeline dan scope of work.
        </p>
        <a href="{{ route('contact') }}" class="btn-primary py-3.5 px-8 text-sm">
            Minta Quotation Resmi &rarr;
        </a>
    </section>
</div>
@endsection
