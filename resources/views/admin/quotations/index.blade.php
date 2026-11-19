@extends('layouts.admin')

@section('title', 'Manajemen Quotations')
@section('header', 'Daftar Penawaran Harga (Quotations)')

@section('content')
<div class="space-y-6">
    <!-- Header Actions & Search -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.quotations.index') }}" class="flex items-center gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nomor penawaran, subjek, klien..."
                   class="px-4 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 w-full sm:w-72">
            
            <select name="status" class="px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                <option value="">Semua Status</option>
                @foreach($statuses as $st)
                    <option value="{{ $st->value }}" {{ request('status') === $st->value ? 'selected' : '' }}>
                        {{ $st->label() }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium transition-colors">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.quotations.create') }}" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium transition-all shadow-lg shadow-blue-500/20 flex items-center gap-2 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Quotation Baru
        </a>
    </div>

    <!-- Table Container -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Nomor Quotation</th>
                        <th class="px-6 py-4">Klien</th>
                        <th class="px-6 py-4">Subjek Proyek</th>
                        <th class="px-6 py-4">Total Penawaran</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Berlaku Hingga</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($quotations as $q)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="px-6 py-4 font-mono text-xs text-blue-400 font-medium">
                                <a href="{{ route('admin.quotations.show', $q) }}" class="hover:underline">
                                    {{ $q->quotation_number }}
                                </a>
                            </td>
                            <td class="px-6 py-4 font-medium text-white">
                                {{ $q->client->name }}
                            </td>
                            <td class="px-6 py-4 text-slate-300">
                                {{ $q->subject }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-white">
                                Rp {{ number_format($q->total, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium 
                                    @if($q->status->value === 'draft') bg-slate-800 text-slate-400
                                    @elseif($q->status->value === 'sent') bg-blue-500/10 text-blue-400 border border-blue-500/20
                                    @elseif($q->status->value === 'accepted') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                                    @elseif($q->status->value === 'rejected') bg-rose-500/10 text-rose-400 border border-rose-500/20
                                    @else bg-amber-500/10 text-amber-400 border border-amber-500/20 @endif">
                                    {{ $q->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                {{ $q->valid_until ? $q->valid_until->format('d M Y') : 'Tanpa batas' }}
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.quotations.show', $q) }}" class="text-xs text-blue-400 hover:text-blue-300 font-medium">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                Belum ada penawaran harga dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($quotations->hasPages())
            <div class="p-4 border-t border-slate-800 bg-slate-900/30">
                {{ $quotations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
