@extends('layouts.admin')

@section('title', 'Manajemen Orders')
@section('header', 'Daftar Pesanan Proyek (Orders)')

@section('content')
<div class="space-y-6">
    <!-- Header Actions & Search -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex items-center gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nomor order, subjek, klien..."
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
    </div>

    <!-- Table Container -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Nomor Order</th>
                        <th class="px-6 py-4">Klien</th>
                        <th class="px-6 py-4">Subjek Pesanan</th>
                        <th class="px-6 py-4">Total Nilai</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Tanggal Konfirmasi</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($orders as $o)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="px-6 py-4 font-mono text-xs text-blue-400 font-medium">
                                <a href="{{ route('admin.orders.show', $o) }}" class="hover:underline">
                                    {{ $o->order_number }}
                                </a>
                            </td>
                            <td class="px-6 py-4 font-medium text-white">
                                {{ $o->client->name }}
                            </td>
                            <td class="px-6 py-4 text-slate-300">
                                {{ $o->subject }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-white">
                                Rp {{ number_format($o->total, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium 
                                    @if($o->status->value === 'pending') bg-amber-500/10 text-amber-400 border border-amber-500/20
                                    @elseif($o->status->value === 'confirmed') bg-blue-500/10 text-blue-400 border border-blue-500/20
                                    @elseif($o->status->value === 'in_progress') bg-indigo-500/10 text-indigo-400 border border-indigo-500/20
                                    @elseif($o->status->value === 'completed') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                                    @else bg-rose-500/10 text-rose-400 border border-rose-500/20 @endif">
                                    {{ $o->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                {{ $o->confirmed_at ? $o->confirmed_at->format('d M Y') : $o->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.orders.show', $o) }}" class="text-xs text-blue-400 hover:text-blue-300 font-medium">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                Belum ada data pesanan (order).
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-slate-800 bg-slate-900/30">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
