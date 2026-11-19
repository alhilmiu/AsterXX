@extends('layouts.admin')

@section('title', 'Manajemen Klien')
@section('header', 'Daftar Klien AsterX')

@section('content')
<div class="space-y-6">
    <!-- Header Actions & Search -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.clients.index') }}" class="flex items-center gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, perusahaan..."
                   class="px-4 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 w-full sm:w-72">
            
            <select name="type" class="px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                <option value="">Semua Tipe</option>
                @foreach($types as $tp)
                    <option value="{{ $tp->value }}" {{ request('type') === $tp->value ? 'selected' : '' }}>
                        {{ $tp->label() }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium transition-colors">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.clients.create') }}" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium transition-all shadow-lg shadow-blue-500/20 flex items-center gap-2 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Klien Baru
        </a>
    </div>

    <!-- Table Container -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Nama Klien / Perusahaan</th>
                        <th class="px-6 py-4">Tipe</th>
                        <th class="px-6 py-4">Kontak Utama</th>
                        <th class="px-6 py-4">Lokasi / Kota</th>
                        <th class="px-6 py-4">Tanggal Daftar</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($clients as $c)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.clients.show', $c) }}" class="font-medium text-white hover:text-blue-400">
                                    {{ $c->name }}
                                </a>
                                @if($c->company)
                                    <p class="text-xs text-slate-400">{{ $c->company }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium 
                                    {{ $c->client_type->value === 'company' ? 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/20' : 'bg-slate-800 text-slate-300' }}">
                                    {{ $c->client_type->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-300">
                                <p>{{ $c->email }}</p>
                                <p class="text-slate-500 mt-0.5">{{ $c->phone ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                {{ $c->city ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                {{ $c->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.clients.show', $c) }}" class="text-xs text-blue-400 hover:text-blue-300 font-medium">
                                    Detail
                                </a>
                                <a href="{{ route('admin.clients.edit', $c) }}" class="text-xs text-slate-400 hover:text-white font-medium">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                Belum ada data klien terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($clients->hasPages())
            <div class="p-4 border-t border-slate-800 bg-slate-900/30">
                {{ $clients->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
