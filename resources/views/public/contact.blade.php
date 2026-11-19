@extends('layouts.public')

@section('title', 'Kontak & Konsultasi — AsterX Solution')

@section('content')
<div class="pt-32 pb-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
    <div class="text-center max-w-2xl mx-auto space-y-4">
        <span class="text-xs font-semibold text-blue-400 uppercase tracking-wider">Hubungi Kami</span>
        <h1 class="text-4xl sm:text-5xl font-extrabold text-white">Mulai Konsultasi Proyek</h1>
        <p class="text-slate-400 text-sm leading-relaxed">
            Sampaikan kebutuhan website Anda. Tim AsterX Solution akan menganalisis kebutuhan Anda dan memberikan rekomendasi solusi terbaik.
        </p>
    </div>

    @if(session('success'))
        <div class="max-w-2xl mx-auto p-5 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Contact Information Card -->
        <div class="bg-slate-900/60 border border-slate-800 rounded-3xl p-8 space-y-8">
            <h3 class="text-xl font-bold text-white">Informasi Kontak</h3>
            <p class="text-xs text-slate-400 leading-relaxed">
                Kami siap membantu menjawab segala pertanyaan terkait pembuatan website, portal internal, maupun aplikasi bisnis kustom.
            </p>

            <div class="space-y-4 text-sm text-slate-300">
                <div class="flex items-start gap-3">
                    <div class="p-2.5 rounded-xl bg-blue-500/10 text-blue-400 border border-blue-500/20 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 uppercase font-semibold">Email</span>
                        <p class="font-medium text-white">{{ \App\Models\SiteSetting::get('company_email', 'contact@asterx.dev') }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="p-2.5 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <span class="text-xs text-slate-500 uppercase font-semibold">WhatsApp / Telepon</span>
                        <p class="font-medium text-white">{{ \App\Models\SiteSetting::get('company_phone', '+62 812-3456-7890') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Consultation Form -->
        <div class="lg:col-span-2 bg-slate-900/60 border border-slate-800 rounded-3xl p-8 sm:p-10 shadow-sm">
            <form method="POST" action="{{ route('contact.submit') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full px-4 py-3 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Alamat Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full px-4 py-3 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nomor WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                               class="w-full px-4 py-3 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Perusahaan / Brand</label>
                        <input type="text" name="company" value="{{ old('company') }}"
                               class="w-full px-4 py-3 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Layanan yang Diminati</label>
                        <select name="service_interest_id" class="w-full px-4 py-3 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                            <option value="">-- Pilih Kategori Layanan --</option>
                            @foreach($services as $srv)
                                <option value="{{ $srv->id }}" {{ old('service_interest_id') == $srv->id ? 'selected' : '' }}>
                                    {{ $srv->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Estimasi Anggaran</label>
                        <input type="text" name="budget_range" value="{{ old('budget_range') }}" placeholder="Contoh: 15jt - 25jt"
                               class="w-full px-4 py-3 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Kebutuhan Proyek atau Pesan Anda *</label>
                    <textarea name="message" rows="5" required placeholder="Ceritakan ide, sasaran, atau referensi website yang Anda inginkan..."
                              class="w-full px-4 py-3 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn-primary w-full py-4 text-sm font-semibold shadow-xl shadow-blue-600/30">
                    Kirim Pesan Konsultasi Sekarang
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
