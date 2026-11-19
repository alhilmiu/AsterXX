@extends('layouts.admin')

@section('title', 'Detail Order ' . $order->order_number)
@section('header', 'Order #' . $order->order_number)

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-slate-400 hover:text-white flex items-center gap-1.5">
            &larr; Kembali ke Daftar Orders
        </a>

        <!-- Status & Actions -->
        <div class="flex items-center gap-3">
            @can('edit orders')
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex items-center gap-2">
                    @csrf
                    <select name="status" class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                        @foreach(\App\Enums\OrderStatus::cases() as $st)
                            <option value="{{ $st->value }}" {{ $order->status->value === $st->value ? 'selected' : '' }}>
                                {{ $st->label() }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs text-white font-medium">
                        Update Status
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <!-- Quick Action Cards: Generate Project & Generate Invoice (DP / Termin / Pelunasan / Full) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Create Project Action Card -->
        <div class="p-5 rounded-2xl bg-blue-500/10 border border-blue-500/20 flex flex-col justify-between" x-data="{ open: false }">
            <div>
                <h4 class="text-white font-semibold text-sm">Pengerjaan Proyek (Multi-Project per Order)</h4>
                <p class="text-xs text-slate-400 mt-1">
                    Order ini memiliki <strong>{{ $order->projects->count() }}</strong> proyek terhubung. Anda dapat memecah pekerjaan menjadi beberapa proyek terpisah.
                </p>
            </div>
            @can('create projects')
                <div class="mt-4">
                    <button type="button" @click="open = !open" class="px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-medium transition-colors">
                        + Buat Proyek Baru dari Order Ini
                    </button>
                </div>

                <div x-show="open" x-cloak class="mt-4 pt-4 border-t border-blue-500/20">
                    <form method="POST" action="{{ route('admin.orders.create-project', $order) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-[11px] uppercase tracking-wider text-slate-300 font-semibold mb-1">Nama Proyek *</label>
                            <input type="text" name="name" value="{{ $order->subject }}" required
                                   class="w-full px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                        </div>
                        <div>
                            <label class="block text-[11px] uppercase tracking-wider text-slate-300 font-semibold mb-1">Project Manager (PIC)</label>
                            <select name="project_manager_id" class="w-full px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                                @foreach($users ?? [] as $u)
                                    <option value="{{ $u->id }}" {{ auth()->id() == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-[11px] uppercase tracking-wider text-slate-300 font-semibold mb-1">Tanggal Mulai</label>
                                <input type="date" name="start_date" value="{{ now()->format('Y-m-d') }}"
                                       class="w-full px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                            </div>
                            <div>
                                <label class="block text-[11px] uppercase tracking-wider text-slate-300 font-semibold mb-1">Deadline</label>
                                <input type="date" name="deadline" value="{{ now()->addMonth()->format('Y-m-d') }}"
                                       class="w-full px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] uppercase tracking-wider text-slate-300 font-semibold mb-1">Deskripsi Proyek</label>
                            <textarea name="description" rows="2" class="w-full px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white"></textarea>
                        </div>
                        <button type="submit" class="w-full py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold">
                            Simpan &amp; Jalankan Proyek
                        </button>
                    </form>
                </div>
            @endcan
        </div>

        <!-- Create Invoice Action Card -->
        @php
            $totalInvoiced = (float) $order->invoices->where('status', '!=', \App\Enums\InvoiceStatus::Cancelled)->sum('total');
            $remainingUninvoiced = max(0, (float) $order->total - $totalInvoiced);
        @endphp
        <div class="p-5 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex flex-col justify-between" x-data="{ open: false, billingType: '{{ $totalInvoiced > 0 ? 'custom_amount' : 'full' }}' }">
            <div>
                <h4 class="text-white font-semibold text-sm">Penagihan &amp; Invoice (DP / Cicilan / Pelunasan)</h4>
                <p class="text-xs text-slate-400 mt-1">
                    Telah ditagihkan: <strong>Rp {{ number_format($totalInvoiced, 0, ',', '.') }}</strong> dari total Order Rp {{ number_format($order->total, 0, ',', '.') }}.
                    (Sisa belum ditagihkan: Rp {{ number_format($remainingUninvoiced, 0, ',', '.') }})
                </p>
            </div>
            @can('create invoices')
                <div class="mt-4">
                    <button type="button" @click="open = !open" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-medium transition-colors">
                        + Terbitkan Tagihan Invoice
                    </button>
                </div>

                <div x-show="open" x-cloak class="mt-4 pt-4 border-t border-emerald-500/20">
                    <form method="POST" action="{{ route('admin.orders.create-invoice', $order) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-[11px] uppercase tracking-wider text-slate-300 font-semibold mb-1">Jenis Tagihan *</label>
                            <select name="billing_type" x-model="billingType" class="w-full px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                                <option value="full">Tagihan Penuh 100% Sesuai Item Order</option>
                                <option value="dp_percent">Tagihan DP / Termin Berdasarkan Persentase (%)</option>
                                <option value="custom_amount">Tagihan Nominal Tertentu (DP / Cicilan / Pelunasan)</option>
                            </select>
                        </div>

                        <div x-show="billingType === 'dp_percent'">
                            <label class="block text-[11px] uppercase tracking-wider text-slate-300 font-semibold mb-1">Persentase Tagihan (%)</label>
                            <input type="number" name="percentage" value="50" min="1" max="100"
                                   class="w-full px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                        </div>

                        <div x-show="billingType === 'custom_amount'">
                            <label class="block text-[11px] uppercase tracking-wider text-slate-300 font-semibold mb-1">Nominal Tagihan (Rp)</label>
                            <input type="number" step="0.01" name="amount" value="{{ $remainingUninvoiced > 0 ? $remainingUninvoiced : ($order->total / 2) }}"
                                   class="w-full px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                        </div>

                        <div>
                            <label class="block text-[11px] uppercase tracking-wider text-slate-300 font-semibold mb-1">Deskripsi / Judul Item Tagihan *</label>
                            <input type="text" name="subject" value="Tagihan Pembayaran: {{ $order->subject }}" required
                                   class="w-full px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                        </div>

                        <div>
                            <label class="block text-[11px] uppercase tracking-wider text-slate-300 font-semibold mb-1">Jatuh Tempo Pembayaran</label>
                            <input type="date" name="due_date" value="{{ now()->addDays(14)->format('Y-m-d') }}"
                                   class="w-full px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                        </div>

                        <button type="submit" class="w-full py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">
                            Konfirmasi &amp; Terbitkan Invoice
                        </button>
                    </form>
                </div>
            @endcan
        </div>
    </div>

    <!-- Order Sheet Box -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl p-8 shadow-sm space-y-8">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 border-b border-slate-800 pb-8">
            <div>
                <span class="text-xs font-mono uppercase tracking-wider text-blue-400 font-semibold">AsterX Order Dokumen</span>
                <h2 class="text-2xl font-bold text-white mt-1">{{ $order->subject }}</h2>
                <p class="text-xs text-slate-400 mt-1">
                    Dibuat oleh: {{ $order->createdBy->name ?? 'Admin' }} &bull;
                    Tanggal Order: {{ $order->order_date ? $order->order_date->format('d M Y') : $order->created_at->format('d M Y') }}
                </p>
            </div>
            <div class="sm:text-right">
                <span class="text-xs font-mono text-slate-400">NOMOR PESANAN</span>
                <p class="text-lg font-bold font-mono text-white">{{ $order->order_number }}</p>
                @if($order->quotation)
                    <p class="text-xs text-blue-400 mt-1">Ref Quotation: <a href="{{ route('admin.quotations.show', $order->quotation) }}" class="underline">{{ $order->quotation->quotation_number }}</a></p>
                @endif
            </div>
        </div>

        <!-- Client Info -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Klien Pemesan</span>
                <p class="font-bold text-white mt-1 text-base">{{ $order->client->name }}</p>
                <p class="text-slate-400 text-xs font-mono">{{ $order->client->client_code }}</p>
                <p class="text-slate-400 text-xs mt-1">{{ $order->client->email }} &bull; {{ $order->client->phone ?? '-' }}</p>
            </div>
            <div class="sm:text-right">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status Order</span>
                <div class="mt-2 sm:flex sm:justify-end">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                        @if($order->status->value === 'pending') bg-amber-500/10 text-amber-400 border border-amber-500/20
                        @elseif($order->status->value === 'confirmed') bg-blue-500/10 text-blue-400 border border-blue-500/20
                        @elseif($order->status->value === 'in_progress') bg-indigo-500/10 text-indigo-400 border border-indigo-500/20
                        @elseif($order->status->value === 'completed') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                        @else bg-rose-500/10 text-rose-400 border border-rose-500/20 @endif">
                        {{ $order->status->label() }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-y border-slate-800">
                    <tr>
                        <th class="py-3 px-4">Deskripsi Layanan / Item (Snapshot)</th>
                        <th class="py-3 px-4 text-center">Qty</th>
                        <th class="py-3 px-4 text-right">Harga Satuan</th>
                        <th class="py-3 px-4 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @foreach($order->items as $item)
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
                    <span class="text-white font-medium">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($order->discount_amount > 0)
                <div class="flex justify-between text-slate-400">
                    <span>Diskon</span>
                    <span class="text-rose-400 font-medium">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                </div>
                @endif
                @if($order->tax_amount > 0)
                <div class="flex justify-between text-slate-400">
                    <span>Pajak ({{ number_format($order->tax_rate, 2) }}%)</span>
                    <span class="text-white font-medium">+ Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="flex justify-between text-base font-bold text-white pt-2 border-t border-slate-800">
                    <span>Total Nilai Pesanan</span>
                    <span class="text-blue-400">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Linked Projects & Linked Invoices -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Linked Projects -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
            <h3 class="text-sm font-bold uppercase tracking-wider text-white">Daftar Proyek Terkait ({{ $order->projects->count() }})</h3>
            @if($order->projects->isEmpty())
                <p class="text-xs text-slate-500">Belum ada proyek untuk order ini.</p>
            @else
                <div class="divide-y divide-slate-800">
                    @foreach($order->projects as $prj)
                        <div class="py-3 flex items-center justify-between text-xs">
                            <div>
                                <a href="{{ route('admin.projects.show', $prj) }}" class="font-mono text-blue-400 font-semibold hover:underline">{{ $prj->project_code }}</a>
                                <p class="text-white font-medium mt-0.5">{{ $prj->name }}</p>
                                <p class="text-slate-400">PM: {{ $prj->projectManager->name ?? '-' }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-0.5 rounded bg-blue-500/10 text-blue-400 font-semibold">{{ $prj->status->label() }}</span>
                                <p class="text-slate-400 font-mono mt-1">{{ number_format($prj->progress, 0) }}%</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Linked Invoices -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
            <h3 class="text-sm font-bold uppercase tracking-wider text-white">Daftar Invoice Terkait ({{ $order->invoices->count() }})</h3>
            @if($order->invoices->isEmpty())
                <p class="text-xs text-slate-500">Belum ada invoice diterbitkan untuk order ini.</p>
            @else
                <div class="divide-y divide-slate-800">
                    @foreach($order->invoices as $inv)
                        <div class="py-3 flex items-center justify-between text-xs">
                            <div>
                                <a href="{{ route('admin.invoices.show', $inv) }}" class="font-mono text-emerald-400 font-semibold hover:underline">{{ $inv->invoice_number }}</a>
                                <p class="text-white font-medium mt-0.5">Total: Rp {{ number_format($inv->total, 0, ',', '.') }}</p>
                                <p class="text-slate-400">Sisa Due: Rp {{ number_format($inv->amount_due, 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-0.5 rounded bg-slate-800 text-slate-200 font-semibold">{{ $inv->status->label() }}</span>
                                <p class="text-slate-500 mt-1">Due: {{ $inv->due_date ? $inv->due_date->format('d M Y') : '-' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
