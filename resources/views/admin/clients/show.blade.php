@extends('layouts.admin')

@section('title', 'Detail Klien ' . $client->name)
@section('header', 'Profil Klien: ' . $client->name)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.clients.index') }}" class="text-sm text-slate-400 hover:text-white flex items-center gap-1.5">
            &larr; Kembali ke Daftar Klien
        </a>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.clients.edit', $client) }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-sm font-medium transition-colors">
                Edit Profil Klien
            </a>
        </div>
    </div>

    <!-- Client Info Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-slate-950 border border-slate-800 rounded-2xl p-6 shadow-sm space-y-6">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="text-xl font-bold text-white">{{ $client->name }}</h3>
                    <p class="text-sm text-slate-400 mt-0.5">{{ $client->company ?? 'Klien Perorangan' }} &bull; Terdaftar sejak {{ $client->created_at->format('d M Y') }}</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                    {{ $client->client_type->value === 'company' ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20' : 'bg-slate-800 text-slate-300' }}">
                    {{ $client->client_type->label() }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-800 text-sm">
                <div>
                    <span class="text-xs font-medium text-slate-500 uppercase">Email</span>
                    <p class="text-slate-200 mt-0.5">{{ $client->email }}</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-slate-500 uppercase">Telepon / WhatsApp</span>
                    <p class="text-slate-200 mt-0.5">{{ $client->phone ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-slate-500 uppercase">NPWP</span>
                    <p class="text-slate-200 mt-0.5">{{ $client->npwp ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-xs font-medium text-slate-500 uppercase">Kota & Negara</span>
                    <p class="text-slate-200 mt-0.5">{{ implode(', ', array_filter([$client->city, $client->province, $client->country])) ?: '-' }}</p>
                </div>
                <div class="sm:col-span-2">
                    <span class="text-xs font-medium text-slate-500 uppercase">Alamat Lengkap</span>
                    <p class="text-slate-200 mt-0.5">{{ $client->address ?? '-' }}</p>
                </div>
            </div>

            @if($client->notes)
            <div class="pt-4 border-t border-slate-800">
                <span class="text-xs font-medium text-slate-500 uppercase">Catatan Klien</span>
                <p class="text-sm text-slate-300 mt-1.5 whitespace-pre-line leading-relaxed bg-slate-900/50 p-4 rounded-xl border border-slate-800/80">
                    {{ $client->notes }}
                </p>
            </div>
            @endif
        </div>

        <!-- Quick Contacts & Relations -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 shadow-sm space-y-6">
            <h4 class="font-semibold text-white border-b border-slate-800 pb-3">Kontak Perwakilan (PIC)</h4>
            
            <div class="space-y-3">
                @forelse($client->contacts as $contact)
                    <div class="p-3 rounded-xl bg-slate-900/60 border border-slate-800/80">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-white">{{ $contact->name }}</p>
                            @if($contact->is_primary)
                                <span class="text-[10px] uppercase font-bold text-blue-400 bg-blue-500/10 px-1.5 py-0.5 rounded">Utama</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $contact->position ?? 'Staff' }}</p>
                        <p class="text-xs text-slate-300 mt-1">{{ $contact->email }} {{ $contact->phone ? '&bull; ' . $contact->phone : '' }}</p>
                    </div>
                @empty
                    <p class="text-xs text-slate-500">Belum ada data kontak terdaftar.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
