@extends('layouts.admin')

@section('title', 'Manajemen Layanan (CMS)')
@section('header', 'Manajemen Layanan & Paket Harga')

@section('content')
<div class="space-y-6">
    <!-- Top Header & Breadcrumb -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="text-xs text-slate-400 mb-1 flex items-center gap-1.5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
                <span>/</span>
                <span class="text-blue-400 font-medium">Layanan</span>
            </nav>
            <p class="text-sm text-slate-400">Kelola katalog layanan digital, paket harga (Service Packages), urutan tampil, dan metadata SEO publik.</p>
        </div>

        @can('create services')
            <a href="{{ route('admin.services.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium transition-all shadow-lg shadow-blue-500/20 flex items-center gap-2 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Layanan
            </a>
        @endcan
    </div>

    <!-- Search & Filter -->
    <form method="GET" action="{{ route('admin.services.index') }}" class="flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama layanan atau slug..."
               class="px-4 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 w-full sm:w-72">
        <select name="status" class="px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
            <option value="">Semua Status</option>
            @foreach($statuses as $st)
                <option value="{{ $st->value }}" {{ request('status') === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
            @endforeach
        </select>
        <select name="sort" class="px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
            <option value="sort_order" {{ request('sort') === 'sort_order' ? 'selected' : '' }}>Urutan Tampil</option>
            <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Nama (A-Z)</option>
            <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Terbaru</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium">Terapkan</button>
    </form>

    <!-- Services Table -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Urutan</th>
                        <th class="px-6 py-4">Layanan &amp; Slug</th>
                        <th class="px-6 py-4">Ringkasan</th>
                        <th class="px-6 py-4">Paket Harga</th>
                        <th class="px-6 py-4">SEO</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($services as $srv)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="px-6 py-4 font-mono text-xs text-slate-400">
                                #{{ $srv->sort_order }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($srv->imageMedia)
                                        <img src="{{ $srv->imageMedia->url }}" alt="{{ $srv->name }}" class="w-10 h-10 rounded-lg object-cover border border-slate-800 shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-blue-600/10 border border-blue-500/20 flex items-center justify-center shrink-0">
                                            <img src="{{ asset('images/favicon-asterx.png') }}" alt="" class="w-5 h-5 object-contain">
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-white">{{ $srv->name }}</p>
                                        <p class="text-xs font-mono text-blue-400">/layanan/{{ $srv->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400 max-w-xs">
                                <p class="line-clamp-2">{{ $srv->short_description ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-800 text-xs font-semibold text-blue-400">
                                    {{ $srv->packages_count }} Paket
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($srv->seo_title && $srv->seo_description)
                                    <span class="text-xs text-emerald-400 font-medium">Lengkap</span>
                                @else
                                    <span class="text-xs text-slate-500">Default</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @php $stVal = $srv->status->value ?? (string) $srv->status; @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    {{ $stVal === 'published' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-amber-500/10 text-amber-400 border border-amber-500/20' }}">
                                    {{ $srv->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                @if($stVal === 'published')
                                    <a href="{{ route('services.show', $srv->slug) }}" target="_blank" class="text-xs text-slate-400 hover:text-white">Lihat Web</a>
                                @endif
                                @can('edit services')
                                    <a href="{{ route('admin.services.edit', $srv) }}" class="text-xs text-blue-400 hover:text-blue-300 font-semibold">Kelola &amp; Paket</a>
                                @endcan
                                @can('delete services')
                                    <form method="POST" action="{{ route('admin.services.destroy', $srv) }}" class="inline" onsubmit="return confirm('Arsipkan layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-rose-400 hover:text-rose-300">Arsip</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                Belum ada layanan yang terdaftar. Klik <strong>Tambah Layanan</strong> untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($services->hasPages())
            <div class="p-4 border-t border-slate-800">{{ $services->links() }}</div>
        @endif
    </div>
</div>
@endsection
