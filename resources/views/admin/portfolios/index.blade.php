@extends('layouts.admin')

@section('title', 'Manajemen Portofolio')
@section('header', 'Portofolio Proyek & Studi Kasus')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="text-xs text-slate-400 mb-1 flex items-center gap-1.5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
                <span>/</span>
                <span class="text-blue-400 font-medium">Portofolio</span>
            </nav>
            <p class="text-sm text-slate-400">Kelola showcase hasil karya proyek, studi kasus, dan galeri screenshot.</p>
        </div>

        @can('create portfolio')
            <a href="{{ route('admin.portfolios.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium transition-all shadow-lg shadow-blue-500/20 flex items-center gap-2 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Portofolio
            </a>
        @endcan
    </div>

    <form method="GET" action="{{ route('admin.portfolios.index') }}" class="flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul proyek, klien, kategori..."
               class="px-4 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 w-full sm:w-72">
        <select name="status" class="px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
            <option value="">Semua Status</option>
            @foreach($statuses as $st)
                <option value="{{ $st->value }}" {{ request('status') === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium">Filter</button>
    </form>

    <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Proyek &amp; Slug</th>
                        <th class="px-6 py-4">Klien</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Tahun</th>
                        <th class="px-6 py-4">Galeri</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($portfolios as $port)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($port->coverMedia)
                                        <img src="{{ $port->coverMedia->url }}" alt="{{ $port->title }}" class="w-12 h-9 rounded-lg object-cover border border-slate-800 shrink-0">
                                    @else
                                        <div class="w-12 h-9 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center text-xs text-blue-400 font-bold shrink-0">
                                            IMG
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-white">{{ $port->title }}</p>
                                        <p class="text-xs font-mono text-blue-400">/portfolio/{{ $port->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-300">{{ $port->client_label ?? '-' }}</td>
                            <td class="px-6 py-4 text-xs text-blue-400 font-medium">{{ $port->category ?? 'Web Development' }}</td>
                            <td class="px-6 py-4 text-xs font-mono text-slate-400">{{ $port->project_year ?? '-' }}</td>
                            <td class="px-6 py-4 text-xs text-slate-300">{{ $port->portfolio_images_count }} gambar</td>
                            <td class="px-6 py-4">
                                @php $stVal = $port->status->value ?? (string) $port->status; @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    {{ $stVal === 'published' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-amber-500/10 text-amber-400 border border-amber-500/20' }}">
                                    {{ $port->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                @if($stVal === 'published')
                                    <a href="{{ route('portfolio.show', $port->slug) }}" target="_blank" class="text-xs text-slate-400 hover:text-white">Lihat</a>
                                @endif
                                @can('edit portfolio')
                                    <a href="{{ route('admin.portfolios.edit', $port) }}" class="text-xs text-blue-400 hover:text-blue-300 font-semibold">Edit &amp; Galeri</a>
                                @endcan
                                @can('delete portfolio')
                                    <form method="POST" action="{{ route('admin.portfolios.destroy', $port) }}" class="inline" onsubmit="return confirm('Arsipkan portofolio ini?')">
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
                                Belum ada proyek portofolio terdaftar. Klik <strong>Tambah Portofolio</strong> untuk membuat showcase proyek.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($portfolios->hasPages())
            <div class="p-4 border-t border-slate-800">{{ $portfolios->links() }}</div>
        @endif
    </div>
</div>
@endsection
