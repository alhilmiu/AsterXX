@extends('layouts.admin')

@section('title', 'Manajemen Invoices')
@section('header', 'Daftar Tagihan (Invoices)')

@section('content')
<div class="space-y-6">
    <!-- Header Actions & Search -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.invoices.index') }}" class="flex items-center gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nomor invoice, subjek, klien..."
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

        @can('create invoices')
            <a href="{{ route('admin.invoices.create') }}" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium transition-all shadow-lg shadow-blue-500/20 flex items-center gap-2 shrink-0">
                + Buat Invoice Baru
            </a>
        @endcan
    </div>

    <!-- Table Container -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Nomor Invoice</th>
                        <th class="px-6 py-4">Klien</th>
                        <th class="px-6 py-4">Total Tagihan</th>
                        <th class="px-6 py-4">Sisa Belum Dibayar</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Jatuh Tempo</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($invoices as $inv)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="px-6 py-4 font-mono text-xs text-blue-400 font-medium">
                                <a href="{{ route('admin.invoices.show', $inv) }}" class="hover:underline">
                                    {{ $inv->invoice_number }}
                                </a>
                            </td>
                            <td class="px-6 py-4 font-medium text-white">
                                {{ $inv->client->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-white">
                                Rp {{ number_format($inv->total, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 font-semibold {{ $inv->amount_due > 0 ? 'text-rose-400' : 'text-emerald-400' }}">
                                Rp {{ number_format($inv->amount_due, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium 
                                    @if($inv->status->value === 'paid') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                                    @elseif($inv->status->value === 'overdue') bg-rose-500/10 text-rose-400 border border-rose-500/20
                                    @elseif($inv->status->value === 'partial') bg-amber-500/10 text-amber-400 border border-amber-500/20
                                    @else bg-blue-500/10 text-blue-400 border border-blue-500/20 @endif">
                                    {{ $inv->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                {{ $inv->due_date ? $inv->due_date->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.invoices.pdf', $inv) }}" class="text-xs text-slate-400 hover:text-white font-medium">
                                    PDF
                                </a>
                                <a href="{{ route('admin.invoices.show', $inv) }}" class="text-xs text-blue-400 hover:text-blue-300 font-medium">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                Belum ada tagihan invoice diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($invoices->hasPages())
            <div class="p-4 border-t border-slate-800 bg-slate-900/30">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
