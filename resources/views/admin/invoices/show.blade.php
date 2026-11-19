@extends('layouts.admin')

@section('title', 'Detail Invoice ' . $invoice->invoice_number)
@section('header', 'Invoice #' . $invoice->invoice_number)

@section('content')
<div class="space-y-6" x-data="{ payModal: false }">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 print:hidden">
        <a href="{{ route('admin.invoices.index') }}" class="text-sm text-slate-400 hover:text-white flex items-center gap-1.5">
            &larr; Kembali ke Daftar Invoices
        </a>

        <div class="flex flex-wrap items-center gap-2.5">
            @can('record payments')
                @if($invoice->amount_due > 0 && $invoice->status->value !== 'cancelled')
                    <button type="button" @click="payModal = true" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition-all shadow-lg shadow-emerald-500/20 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        Catat Pembayaran
                    </button>
                @endif
            @endcan

            <a href="{{ route('admin.invoices.pdf', ['invoice' => $invoice, 'stream' => 1]) }}" target="_blank" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-blue-400 text-xs font-semibold transition-colors flex items-center gap-1.5">
                Preview PDF
            </a>
            <a href="{{ route('admin.invoices.pdf', $invoice) }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold transition-colors flex items-center gap-1.5">
                Unduh PDF
            </a>
            <button type="button" onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700 text-xs font-semibold text-slate-300 transition-colors">
                Print
            </button>
        </div>
    </div>

    <!-- Invoice Sheet Box -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl p-8 shadow-sm space-y-8">
        <!-- Header Sheet -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 border-b border-slate-800 pb-8">
            <div>
                <span class="text-xs font-mono uppercase tracking-wider text-blue-400 font-semibold">AsterX Solution Invoice</span>
                <h2 class="text-2xl font-bold text-white mt-1">{{ $invoice->subject }}</h2>
                <p class="text-xs text-slate-400 mt-1">
                    Diterbitkan pada: {{ $invoice->issued_at ? $invoice->issued_at->format('d M Y') : ($invoice->issue_date ? $invoice->issue_date->format('d M Y') : $invoice->created_at->format('d M Y')) }}
                </p>
            </div>
            <div class="sm:text-right">
                <span class="text-xs font-mono text-slate-400">NOMOR INVOICE</span>
                <p class="text-lg font-bold font-mono text-white">{{ $invoice->invoice_number }}</p>
                <p class="text-xs text-slate-400 mt-1">Jatuh Tempo: {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '-' }}</p>
                @if($invoice->order)
                    <p class="text-xs text-blue-400 mt-1">Ref Order: <a href="{{ route('admin.orders.show', $invoice->order) }}" class="underline font-mono">{{ $invoice->order->order_number }}</a></p>
                @endif
            </div>
        </div>

        <!-- Client & Status Info -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Ditagihkan Kepada</span>
                <p class="font-bold text-white mt-1 text-base">{{ $invoice->client->name }}</p>
                <p class="text-slate-400 text-xs font-mono">{{ $invoice->client->client_code }}</p>
                <p class="text-slate-400 text-xs mt-1">{{ $invoice->client->email }} &bull; {{ $invoice->client->phone ?? '-' }}</p>
            </div>
            <div class="sm:text-right">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status Pembayaran</span>
                <div class="mt-2 sm:flex sm:justify-end">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                        @if($invoice->status->value === 'paid') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                        @elseif($invoice->status->value === 'overdue') bg-rose-500/10 text-rose-400 border border-rose-500/20
                        @elseif(in_array($invoice->status->value, ['partial', 'partially_paid'], true)) bg-amber-500/10 text-amber-400 border border-amber-500/20
                        @else bg-blue-500/10 text-blue-400 border border-blue-500/20 @endif">
                        {{ $invoice->status->label() }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-y border-slate-800">
                    <tr>
                        <th class="py-3 px-4">Deskripsi Layanan / Item</th>
                        <th class="py-3 px-4 text-center">Qty</th>
                        <th class="py-3 px-4 text-right">Harga Satuan</th>
                        <th class="py-3 px-4 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @foreach($invoice->items as $item)
                        <tr>
                            <td class="py-4 px-4">
                                <p class="font-medium text-white">{{ $item->name }}</p>
                                @if($item->description)
                                    <p class="text-xs text-slate-400 mt-1 whitespace-pre-line">{{ $item->description }}</p>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center text-slate-300">
                                {{ number_format($item->quantity, 0) }} {{ $item->unit ?? 'unit' }}
                            </td>
                            <td class="py-4 px-4 text-right text-slate-300">
                                Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4 text-right font-semibold text-white">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Calculation Summary -->
        <div class="flex justify-end pt-4 border-t border-slate-800">
            <div class="w-full max-w-sm space-y-2.5 text-sm">
                <div class="flex justify-between text-slate-400">
                    <span>Subtotal</span>
                    <span class="text-white font-medium">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($invoice->discount_amount > 0)
                <div class="flex justify-between text-slate-400">
                    <span>Diskon</span>
                    <span class="text-rose-400 font-medium">- Rp {{ number_format($invoice->discount_amount, 0, ',', '.') }}</span>
                </div>
                @endif
                @if($invoice->tax_amount > 0)
                <div class="flex justify-between text-slate-400">
                    <span>Pajak ({{ number_format($invoice->tax_rate, 2) }}%)</span>
                    <span class="text-white font-medium">+ Rp {{ number_format($invoice->tax_amount, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between text-base font-bold text-white pt-2 border-t border-slate-800">
                    <span>Total Invoice</span>
                    <span class="text-blue-400">Rp {{ number_format($invoice->total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm text-emerald-400">
                    <span>Total Dibayar (Verified)</span>
                    <span class="font-semibold">Rp {{ number_format($invoice->amount_paid, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm text-rose-400 font-bold pt-1 border-t border-slate-800">
                    <span>Sisa Tagihan (Outstanding)</span>
                    <span>Rp {{ number_format($invoice->amount_due, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Payments Log History -->
        <div class="pt-6 border-t border-slate-800 space-y-4">
            <h4 class="text-sm font-bold uppercase tracking-wider text-slate-300">Riwayat Pembayaran Masuk</h4>
            @if($invoice->payments->isEmpty())
                <p class="text-xs text-slate-500">Belum ada riwayat pembayaran untuk tagihan ini.</p>
            @else
                <div class="divide-y divide-slate-800/80">
                    @foreach($invoice->payments as $pay)
                        <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                            <div>
                                <span class="font-semibold text-white">Rp {{ number_format($pay->amount, 0, ',', '.') }}</span>
                                <span class="text-slate-400">via {{ $pay->payment_method->label() }}</span>
                                @if($pay->external_reference) &bull; <span class="text-slate-300 font-mono">Ref: {{ $pay->external_reference }}</span> @endif
                                @if($pay->notes) &bull; <span class="text-slate-400">{{ $pay->notes }}</span> @endif
                                <p class="text-slate-500 text-[11px] mt-0.5">
                                    Tanggal: {{ $pay->payment_date ? $pay->payment_date->format('d M Y') : '-' }}
                                    &bull; Dicatat oleh {{ $pay->recordedBy->name ?? 'Admin' }}
                                    @if($pay->verifiedBy) &bull; Diverifikasi oleh {{ $pay->verifiedBy->name }} @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium
                                    @if($pay->status->value === 'verified') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                                    @elseif($pay->status->value === 'pending') bg-amber-500/10 text-amber-400 border border-amber-500/20
                                    @else bg-rose-500/10 text-rose-400 border border-rose-500/20 @endif">
                                    {{ $pay->status->label() }}
                                </span>

                                @if($pay->status->value === 'pending')
                                    @can('verify payments')
                                        <form method="POST" action="{{ route('admin.invoices.payments.verify', [$invoice, $pay]) }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="action" value="verify">
                                            <button type="submit" class="px-2.5 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-white text-[11px] font-semibold">
                                                Verifikasi
                                            </button>
                                        </form>
                                    @endcan
                                    @can('reject payments')
                                        <form method="POST" action="{{ route('admin.invoices.payments.verify', [$invoice, $pay]) }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="action" value="reject">
                                            <button type="submit" class="px-2.5 py-1 rounded bg-rose-600/20 hover:bg-rose-600/30 text-rose-400 text-[11px] font-semibold">
                                                Tolak
                                            </button>
                                        </form>
                                    @endcan
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Catat Pembayaran -->
    <div x-show="payModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 max-w-md w-full space-y-5">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h4 class="font-bold text-white text-base">Catat Pembayaran Masuk</h4>
                <button type="button" @click="payModal = false" class="text-slate-400 hover:text-white">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.invoices.payments.store', $invoice) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs uppercase font-semibold text-slate-400 mb-1">Nominal Pembayaran (Maks: Rp {{ number_format($invoice->amount_due, 0, ',', '.') }}) *</label>
                    <input type="number" step="0.01" name="amount" min="1" max="{{ $invoice->amount_due }}" value="{{ $invoice->amount_due }}" required
                           class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs uppercase font-semibold text-slate-400 mb-1">Metode *</label>
                        <select name="payment_method" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                            <option value="bank_transfer">Transfer Bank</option>
                            <option value="cash">Tunai</option>
                            <option value="qris">QRIS</option>
                            <option value="cheque">Cek / Giro</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-semibold text-slate-400 mb-1">Tanggal Bayar *</label>
                        <input type="date" name="payment_date" value="{{ now()->format('Y-m-d') }}" required
                               class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-xs uppercase font-semibold text-slate-400 mb-1">Nomor Referensi Transaksi</label>
                    <input type="text" name="reference_number" placeholder="Nomor bukti transfer"
                           class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs uppercase font-semibold text-slate-400 mb-1">Status Pencatatan</label>
                    <select name="status" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                        <option value="verified">Langsung Terverifikasi (Valid)</option>
                        <option value="pending">Pending (Menunggu Verifikasi)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs uppercase font-semibold text-slate-400 mb-1">Catatan</label>
                    <input type="text" name="notes" placeholder="Contoh: Pembayaran DP 50% via BCA"
                           class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-800">
                    <button type="button" @click="payModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-xs text-white">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-xs font-semibold text-white">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
