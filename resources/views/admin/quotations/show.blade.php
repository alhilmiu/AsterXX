@extends('layouts.admin')

@section('title', 'Detail Quotation ' . $quotation->quotation_number)
@section('header', 'Quotation #' . $quotation->quotation_number)

@section('content')
<div class="space-y-6">
    <!-- Top Bar & Contextual Action Buttons -->
    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 print:hidden">
        <a href="{{ route('admin.quotations.index') }}" class="text-sm text-slate-400 hover:text-white flex items-center gap-1.5">
            &larr; Kembali ke Daftar Quotations
        </a>

        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Edit Button (Available if not yet converted to Order) -->
            @can('edit quotations')
                @if(!$quotation->order)
                    <a href="{{ route('admin.quotations.edit', $quotation) }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-white transition-colors">
                        Edit Quotation
                    </a>
                @endif
            @endcan

            <!-- Quick Status Workflow Buttons -->
            @if(!$quotation->order)
                @if($quotation->status->value === 'draft')
                    @can('send quotations')
                        <form method="POST" action="{{ route('admin.quotations.status', $quotation) }}" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="sent">
                            <button type="submit" class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold transition-colors">
                                Kirim Penawaran (Mark Sent)
                            </button>
                        </form>
                    @endcan
                @endif

                @if(in_array($quotation->status->value, ['draft', 'sent'], true))
                    @can('edit quotations')
                        <form method="POST" action="{{ route('admin.quotations.status', $quotation) }}" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="accepted">
                            <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-600/20 hover:bg-emerald-600/30 border border-emerald-500/30 text-emerald-400 text-xs font-semibold transition-colors">
                                Tandai Accepted
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.quotations.status', $quotation) }}" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="px-3.5 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/20 text-rose-400 text-xs font-semibold transition-colors">
                                Tandai Rejected
                            </button>
                        </form>
                    @endcan
                @endif
            @endif

            <!-- Convert to Order Button (ONLY when Accepted and no Order yet) -->
            @can('convert quotations')
                @if(!$quotation->order && $quotation->status->value === 'accepted')
                    <form method="POST" action="{{ route('admin.quotations.convert', $quotation) }}" onsubmit="return confirm('Konversi quotation Accepted ini menjadi Order resmi?')">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition-all shadow-lg shadow-emerald-500/20 flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Convert to Order
                        </button>
                    </form>
                @endif
            @endcan

            @if($quotation->order)
                <a href="{{ route('admin.orders.show', $quotation->order) }}" class="px-3.5 py-2 rounded-xl bg-blue-500/10 text-blue-400 border border-blue-500/20 text-xs font-semibold">
                    Lihat Order: {{ $quotation->order->order_number }} &rarr;
                </a>
            @endif

            <!-- Preview, Download PDF & Print -->
            <a href="{{ route('admin.quotations.pdf', ['quotation' => $quotation, 'stream' => 1]) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-blue-400 transition-colors">
                Preview PDF
            </a>
            <a href="{{ route('admin.quotations.pdf', $quotation) }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 transition-colors">
                Download PDF
            </a>
            <button type="button" onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-700 text-xs font-semibold text-slate-300 transition-colors">
                Print
            </button>

            <!-- Status Selector Dropdown -->
            @can('edit quotations')
                <form method="POST" action="{{ route('admin.quotations.status', $quotation) }}" class="flex items-center gap-1.5">
                    @csrf
                    <select name="status" class="px-2.5 py-1.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                        @foreach(\App\Enums\QuotationStatus::cases() as $st)
                            <option value="{{ $st->value }}" {{ $quotation->status->value === $st->value ? 'selected' : '' }}>
                                {{ $st->label() }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs text-white font-medium">
                        Set Status
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <!-- Quotation Sheet Box -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl p-8 shadow-sm space-y-8">
        <!-- Header Sheet -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 border-b border-slate-800 pb-8">
            <div>
                <span class="text-xs font-mono uppercase tracking-wider text-blue-400 font-semibold">AsterX Solution — Quotation</span>
                <h2 class="text-2xl font-bold text-white mt-1">{{ $quotation->subject }}</h2>
                <p class="text-xs text-slate-400 mt-1">
                    Dibuat oleh: {{ $quotation->createdBy->name ?? 'Admin' }} &bull;
                    Tanggal Terbit: {{ $quotation->issue_date ? $quotation->issue_date->format('d M Y') : $quotation->created_at->format('d M Y') }}
                </p>
            </div>
            <div class="sm:text-right">
                <span class="text-xs font-mono text-slate-400">NOMOR PENAWARAN</span>
                <p class="text-lg font-bold font-mono text-white">{{ $quotation->quotation_number }}</p>
                <p class="text-xs text-slate-400 mt-1">Berlaku sampai: {{ $quotation->valid_until ? $quotation->valid_until->format('d M Y') : 'Tanpa batas' }}</p>
            </div>
        </div>

        <!-- Client Info -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Ditujukan Kepada</span>
                <p class="font-bold text-white mt-1 text-base">{{ $quotation->client->name }}</p>
                <p class="text-slate-400 text-xs font-mono">{{ $quotation->client->client_code }}</p>
                <p class="text-slate-400 text-xs mt-1">{{ $quotation->client->email }} &bull; {{ $quotation->client->phone ?? '-' }}</p>
                <p class="text-slate-400 text-xs mt-0.5">{{ $quotation->client->address ?? '-' }}</p>
            </div>
            <div class="sm:text-right">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status Penawaran</span>
                <div class="mt-2 sm:flex sm:justify-end">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                        @if($quotation->status->value === 'draft') bg-slate-800 text-slate-400
                        @elseif($quotation->status->value === 'sent') bg-blue-500/10 text-blue-400 border border-blue-500/20
                        @elseif($quotation->status->value === 'accepted') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                        @elseif($quotation->status->value === 'rejected') bg-rose-500/10 text-rose-400 border border-rose-500/20
                        @else bg-amber-500/10 text-amber-400 border border-amber-500/20 @endif">
                        {{ $quotation->status->label() }}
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
                    @foreach($quotation->items as $item)
                        <tr>
                            <td class="py-4 px-4">
                                <p class="font-medium text-white">{{ $item->item_name_snapshot }}</p>
                                @if($item->description_snapshot)
                                    <p class="text-xs text-slate-400 mt-1 whitespace-pre-line">{{ $item->description_snapshot }}</p>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center text-slate-300">
                                {{ number_format($item->quantity, 0) }} {{ $item->unit ?? 'unit' }}
                            </td>
                            <td class="py-4 px-4 text-right text-slate-300">
                                Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4 text-right font-semibold text-white">
                                Rp {{ number_format($item->line_subtotal, 0, ',', '.') }}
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
                    <span class="text-white font-medium">Rp {{ number_format($quotation->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($quotation->discount_amount > 0)
                <div class="flex justify-between text-slate-400">
                    <span>Diskon</span>
                    <span class="text-rose-400 font-medium">- Rp {{ number_format($quotation->discount_amount, 0, ',', '.') }}</span>
                </div>
                @endif
                @if($quotation->tax_amount > 0)
                <div class="flex justify-between text-slate-400">
                    <span>Pajak ({{ number_format($quotation->tax_rate, 2) }}%)</span>
                    <span class="text-white font-medium">+ Rp {{ number_format($quotation->tax_amount, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between text-base font-bold text-white pt-2 border-t border-slate-800">
                    <span>Total Penawaran</span>
                    <span class="text-blue-400">Rp {{ number_format($quotation->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        @if($quotation->notes || $quotation->terms)
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-6 border-t border-slate-800 text-xs text-slate-400">
            @if($quotation->notes)
            <div>
                <span class="font-semibold uppercase tracking-wider text-slate-300">Catatan Tambahan</span>
                <p class="mt-1 leading-relaxed whitespace-pre-line">{{ $quotation->notes }}</p>
            </div>
            @endif
            @if($quotation->terms)
            <div>
                <span class="font-semibold uppercase tracking-wider text-slate-300">Syarat &amp; Ketentuan</span>
                <p class="mt-1 leading-relaxed whitespace-pre-line">{{ $quotation->terms }}</p>
            </div>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection
