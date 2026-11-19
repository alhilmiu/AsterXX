@extends('layouts.admin')

@section('title', 'Manajemen Testimoni')
@section('header', 'Manajemen Testimoni Klien')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="text-xs text-slate-400 mb-1 flex items-center gap-1.5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
                <span>/</span>
                <span class="text-blue-400 font-medium">Testimonial</span>
            </nav>
            <p class="text-sm text-slate-400">Kelola ulasan dan testimoni asli dari klien yang ditampilkan di halaman utama.</p>
        </div>

        @can('create testimonials')
            <a href="{{ route('admin.testimonials.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium shadow-lg shadow-blue-500/20 flex items-center gap-2 shrink-0">
                + Tambah Testimoni
            </a>
        @endcan
    </div>

    <form method="GET" action="{{ route('admin.testimonials.index') }}" class="flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama klien, perusahaan, isi kutipan..."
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
                        <th class="px-6 py-4">Urutan</th>
                        <th class="px-6 py-4">Klien &amp; Perusahaan</th>
                        <th class="px-6 py-4">Isi Testimoni</th>
                        <th class="px-6 py-4">Rating</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($testimonials as $testi)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="px-6 py-4 font-mono text-xs text-slate-400">#{{ $testi->sort_order }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($testi->imageMedia)
                                        <img src="{{ $testi->imageMedia->url }}" alt="" class="w-9 h-9 rounded-full object-cover border border-slate-700 shrink-0">
                                    @else
                                        <div class="w-9 h-9 rounded-full bg-blue-600/20 text-blue-400 flex items-center justify-center font-bold text-xs shrink-0">
                                            {{ substr($testi->client_display_name, 0, 1) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-white">{{ $testi->client_display_name }}</p>
                                        <p class="text-xs text-slate-400">{{ implode(' • ', array_filter([$testi->role, $testi->company])) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-300 max-w-md">
                                <p class="line-clamp-2 italic">"{{ $testi->quote }}"</p>
                            </td>
                            <td class="px-6 py-4 text-xs text-amber-400 font-bold">
                                {{ $testi->rating ?? 5 }} / 5 ★
                            </td>
                            <td class="px-6 py-4">
                                @php $stVal = $testi->status->value ?? (string) $testi->status; @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    {{ $stVal === 'published' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-amber-500/10 text-amber-400 border border-amber-500/20' }}">
                                    {{ $testi->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                @can('edit testimonials')
                                    <a href="{{ route('admin.testimonials.edit', $testi) }}" class="text-xs text-blue-400 hover:text-blue-300 font-semibold">Edit</a>
                                @endcan
                                @can('delete testimonials')
                                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testi) }}" class="inline" onsubmit="return confirm('Arsipkan testimoni ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-rose-400 hover:text-rose-300">Arsip</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                Belum ada data testimoni klien. Klik <strong>+ Tambah Testimoni</strong> untuk menambahkan testimoni terverifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($testimonials->hasPages())
            <div class="p-4 border-t border-slate-800">{{ $testimonials->links() }}</div>
        @endif
    </div>
</div>
@endsection
