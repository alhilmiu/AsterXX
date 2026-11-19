@extends('layouts.admin')

@section('title', 'Riwayat Pembayaran')
@section('header', 'Manajemen & Verifikasi Pembayaran')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="text-xs text-slate-400 mb-1 flex items-center gap-1.5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
                <span>/</span>
                <span class="text-blue-400 font-medium">Pembayaran</span>
            </nav>
            <p class="text-sm text-slate-400">Daftar seluruh transaksi penerimaan pembayaran dari invoice klien.</p>
        </div>

        <div class="bg-slate-950 border border-emerald-500/30 rounded-2xl px-5 py-3">
            <span class="text-[11px] uppercase tracking-wider text-slate-400 block">Total Penerimaan Terverifikasi</span>
            <span class="text-lg font-bold text-emerald-400">Rp {{ number_format((float) $totalVerified, 0, ',', '.') }}</span>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.payments.index') }}" class="flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no invoice, klien, referensi..."
               class="px-4 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 w-full sm:w-72">
        <select name="status" class="px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
            <option value="">Semua Status</option>
            @foreach($statuses as $st)
                <option value="{{ $st->value }}" {{ request('status') === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium">Filter</button>
    </form>

    <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Invoice &amp; Klien</th>
                        <th class="px-6 py-4">Metode &amp; Referensi</th>
                        <th class="px-6 py-4">Nominal</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Dicatat Oleh</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($payments as $pay)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="px-6 py-4 text-xs text-slate-300">
                                {{ $pay->payment_date ? $pay->payment_date->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($pay->invoice)
                                    <a href="{{ route('admin.invoices.show', $pay->invoice) }}" class="font-mono text-xs text-blue-400 hover:underline font-semibold">
                                        {{ $pay->invoice->invoice_number }}
                                    </a>
                                    <p class="text-xs text-slate-400">{{ $pay->invoice->client->name ?? '-' }}</p>
                                @else
                                    <span>-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs">
                                <span class="text-white font-medium">{{ $pay->method->label() ?? $pay->method }}</span>
                                @if($pay->external_reference)
                                    <span class="block text-slate-500 font-mono">Ref: {{ $pay->external_reference }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-bold text-emerald-400">
                                Rp {{ number_format((float) $pay->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                    {{ $pay->status->label() ?? $pay->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                {{ $pay->recordedBy->name ?? 'Admin' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($pay->invoice)
                                    <a href="{{ route('admin.invoices.show', $pay->invoice) }}" class="text-xs text-blue-400 hover:text-blue-300 font-medium">Lihat Invoice &rarr;</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                Belum ada catatan pembayaran masuk. Pembayaran dapat dicatat melalui detail masing-masing Invoice.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="p-4 border-t border-slate-800">{{ $payments->links() }}</div>
        @endif
    </div>
</div>
@endsection
