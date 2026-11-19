@extends('layouts.admin')

@section('title', 'Manajemen FAQ')
@section('header', 'Frequently Asked Questions (FAQ)')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="text-xs text-slate-400 mb-1 flex items-center gap-1.5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
                <span>/</span>
                <span class="text-blue-400 font-medium">FAQ</span>
            </nav>
            <p class="text-sm text-slate-400">Kelola daftar tanya-jawab umum yang tampil secara interaktif (accordion) di website publik.</p>
        </div>

        @can('create faqs')
            <a href="{{ route('admin.faqs.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium shadow-lg shadow-blue-500/20 flex items-center gap-2 shrink-0">
                + Tambah FAQ
            </a>
        @endcan
    </div>

    <form method="GET" action="{{ route('admin.faqs.index') }}" class="flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pertanyaan atau jawaban..."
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
                        <th class="px-6 py-4">Pertanyaan &amp; Jawaban</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($faqs as $faq)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="px-6 py-4 font-mono text-xs text-slate-400">#{{ $faq->sort_order }}</td>
                            <td class="px-6 py-4 max-w-xl">
                                <p class="font-semibold text-white">{{ $faq->question }}</p>
                                <p class="text-xs text-slate-400 mt-1 line-clamp-2">{{ $faq->answer }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs text-blue-400">{{ $faq->category ?? 'Umum' }}</td>
                            <td class="px-6 py-4">
                                @php $stVal = $faq->status->value ?? (string) $faq->status; @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    {{ $stVal === 'published' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-amber-500/10 text-amber-400 border border-amber-500/20' }}">
                                    {{ $faq->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                @can('edit faqs')
                                    <a href="{{ route('admin.faqs.edit', $faq) }}" class="text-xs text-blue-400 hover:text-blue-300 font-semibold">Edit</a>
                                @endcan
                                @can('delete faqs')
                                    <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="inline" onsubmit="return confirm('Arsipkan FAQ ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-rose-400 hover:text-rose-300">Arsip</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                                Belum ada item FAQ terdaftar. Klik <strong>+ Tambah FAQ</strong> untuk menambahkan pertanyaan baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($faqs->hasPages())
            <div class="p-4 border-t border-slate-800">{{ $faqs->links() }}</div>
        @endif
    </div>
</div>
@endsection
