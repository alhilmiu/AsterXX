@extends('layouts.admin')

@section('title', 'Detail Lead ' . $lead->lead_number)
@section('header', 'Detail Lead #' . $lead->lead_number)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.leads.index') }}" class="text-sm text-slate-400 hover:text-white flex items-center gap-1.5">
            &larr; Kembali ke Daftar Leads
        </a>

        <div class="flex items-center gap-3">
            @if(!$lead->client)
                <form method="POST" action="{{ route('admin.leads.convert', $lead) }}" onsubmit="return confirm('Apakah Anda yakin ingin mengonversi lead ini menjadi Klien resmi?')">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-medium transition-all shadow-lg shadow-emerald-500/20 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Konversi Jadi Klien
                    </button>
                </form>
            @else
                <span class="px-3 py-1.5 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-xs font-medium">
                    ✓ Sudah Terkonversi Jadi Klien
                </span>
            @endif

            <a href="{{ route('admin.leads.edit', $lead) }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-sm font-medium transition-colors">
                Edit Lead
            </a>
        </div>
    </div>

    <!-- Grid Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Lead Info Card -->
        <div class="lg:col-span-2 bg-slate-950 border border-slate-800 rounded-2xl p-6 shadow-sm space-y-6">
            <div>
                <h3 class="text-lg font-semibold text-white mb-1">{{ $lead->name }}</h3>
                <p class="text-sm text-slate-400">{{ $lead->company ?? 'Perorangan' }} &bull; Didaftarkan pada {{ $lead->created_at->format('d M Y, H:i') }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-800">
                <div>
                    <span class="text-xs font-medium text-slate-500 uppercase">Alamat Email</span>
                    <p class="text-sm text-slate-200 mt-0.5">{{ $lead->email }}</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-slate-500 uppercase">Nomor Telepon</span>
                    <p class="text-sm text-slate-200 mt-0.5">{{ $lead->phone ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-slate-500 uppercase">Layanan Diminati</span>
                    <p class="text-sm text-slate-200 mt-0.5">{{ $lead->serviceInterest->name ?? 'Layanan Umum' }}</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-slate-500 uppercase">Estimasi Budget</span>
                    <p class="text-sm text-slate-200 mt-0.5">{{ $lead->budget_range ?? 'Tidak ditentukan' }}</p>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800">
                <span class="text-xs font-medium text-slate-500 uppercase">Pesan / Kebutuhan Awal</span>
                <p class="text-sm text-slate-300 mt-1.5 whitespace-pre-line leading-relaxed bg-slate-900/50 p-4 rounded-xl border border-slate-800/80">
                    {{ $lead->message ?? 'Tidak ada pesan khusus.' }}
                </p>
            </div>

            @if($lead->notes)
            <div class="pt-4 border-t border-slate-800">
                <span class="text-xs font-medium text-slate-500 uppercase">Catatan Internal Admin</span>
                <p class="text-sm text-slate-300 mt-1.5 whitespace-pre-line leading-relaxed bg-amber-500/5 p-4 rounded-xl border border-amber-500/10">
                    {{ $lead->notes }}
                </p>
            </div>
            @endif
        </div>

        <!-- Status & Meta Card -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 shadow-sm space-y-6">
            <h4 class="font-semibold text-white border-b border-slate-800 pb-3">Status & Penugasan</h4>

            <div>
                <span class="text-xs font-medium text-slate-500 uppercase">Status Lead</span>
                <div class="mt-1.5">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                        @if($lead->status->value === 'new') bg-blue-500/10 text-blue-400 border border-blue-500/20
                        @elseif($lead->status->value === 'won') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                        @elseif($lead->status->value === 'lost') bg-rose-500/10 text-rose-400 border border-rose-500/20
                        @else bg-amber-500/10 text-amber-400 border border-amber-500/20 @endif">
                        {{ $lead->status->label() }}
                    </span>
                </div>
            </div>

            <div>
                <span class="text-xs font-medium text-slate-500 uppercase">Sumber Lead</span>
                <p class="text-sm text-slate-300 mt-0.5">{{ $lead->source->label() }}</p>
            </div>

            <div>
                <span class="text-xs font-medium text-slate-500 uppercase">PIC Ditugaskan</span>
                <p class="text-sm text-slate-300 mt-0.5">{{ $lead->assignedUser->name ?? 'Belum Ditugaskan' }}</p>
            </div>

            <div>
                <span class="text-xs font-medium text-slate-500 uppercase">Waktu Dihubungi</span>
                <p class="text-sm text-slate-300 mt-0.5">{{ $lead->contacted_at ? $lead->contacted_at->format('d M Y, H:i') : 'Belum dihubungi' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
