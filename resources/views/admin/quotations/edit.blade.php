@extends('layouts.admin')

@section('title', 'Edit Quotation ' . $quotation->quotation_number)
@section('header', 'Edit Penawaran Harga: ' . $quotation->quotation_number)

@section('content')
@php
    $initialItems = $quotation->items->map(fn($it) => [
        'name' => $it->item_name_snapshot,
        'description' => $it->description_snapshot ?? '',
        'quantity' => (float) $it->quantity,
        'unit' => $it->unit ?? 'unit',
        'unit_price' => (float) $it->unit_price,
    ])->values()->toArray();
    if (empty($initialItems)) {
        $initialItems = [['name' => '', 'description' => '', 'quantity' => 1, 'unit' => 'unit', 'unit_price' => 0]];
    }
@endphp
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    items: {{ json_encode($initialItems) }},
    discountType: '{{ $quotation->discount_type === 'percent' ? 'percentage' : ($quotation->discount_type ?? '') }}',
    discountValue: {{ (float) ($quotation->discount_value ?? 0) }},
    taxRate: {{ (float) ($quotation->tax_rate ?? 0) }},
    addItem() {
        this.items.push({ name: '', description: '', quantity: 1, unit: 'unit', unit_price: 0 });
    },
    removeItem(index) {
        if (this.items.length > 1) {
            this.items.splice(index, 1);
        }
    },
    calculateSubtotal() {
        return this.items.reduce((sum, it) => sum + ((parseFloat(it.quantity) || 0) * (parseFloat(it.unit_price) || 0)), 0);
    },
    calculateDiscount() {
        let sub = this.calculateSubtotal();
        if (this.discountType === 'percentage' || this.discountType === 'percent') {
            return (sub * (this.discountValue || 0)) / 100;
        } else if (this.discountType === 'fixed') {
            return Math.min(this.discountValue || 0, sub);
        }
        return 0;
    },
    calculateTax() {
        let afterDisc = Math.max(0, this.calculateSubtotal() - this.calculateDiscount());
        return (afterDisc * (this.taxRate || 0)) / 100;
    },
    calculateTotal() {
        return Math.max(0, this.calculateSubtotal() - this.calculateDiscount()) + this.calculateTax();
    },
    formatRupiah(val) {
        return 'Rp ' + Math.round(val || 0).toLocaleString('id-ID');
    }
}">
    <a href="{{ route('admin.quotations.show', $quotation) }}" class="text-sm text-slate-400 hover:text-white flex items-center gap-1.5">
        &larr; Kembali ke Detail Quotation
    </a>

    <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('admin.quotations.update', $quotation) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Pilih Klien *</label>
                    <select name="client_id" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}" {{ old('client_id', $quotation->client_id) == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->client_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Tanggal Terbit</label>
                    <input type="date" name="issue_date" value="{{ old('issue_date', $quotation->issue_date ? $quotation->issue_date->format('Y-m-d') : now()->format('Y-m-d')) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Masa Berlaku Hingga</label>
                    <input type="date" name="valid_until" value="{{ old('valid_until', $quotation->valid_until ? $quotation->valid_until->format('Y-m-d') : '') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Tipe Diskon</label>
                    <select name="discount_type" x-model="discountType" class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                        <option value="">Tanpa Diskon</option>
                        <option value="percentage">Persentase (%)</option>
                        <option value="fixed">Nominal Tetap (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nilai Diskon</label>
                    <input type="number" name="discount_value" x-model.number="discountValue" min="0" step="any"
                           class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Pajak / PPN (%)</label>
                    <input type="number" name="tax_rate" x-model.number="taxRate" min="0" max="100" step="any"
                           class="w-full px-3 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
            </div>

            <!-- Items Section -->
            <div class="pt-6 border-t border-slate-800 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-300">Rincian Item / Layanan</h3>
                    <button type="button" @click="addItem()" class="text-xs text-blue-400 hover:text-blue-300 font-medium">
                        + Tambah Baris Item
                    </button>
                </div>

                <div class="space-y-4">
                    <template x-for="(it, idx) in items" :key="idx">
                        <div class="p-4 rounded-xl bg-slate-900/60 border border-slate-800 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-mono text-slate-500" x-text="'Item #' + (idx + 1)"></span>
                                <button type="button" @click="removeItem(idx)" x-show="items.length > 1" class="text-xs text-rose-400 hover:text-rose-300">
                                    Hapus
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                <div class="sm:col-span-6">
                                    <input type="text" :name="`items[${idx}][name]`" x-model="it.name" placeholder="Nama layanan / item" required
                                           class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-800 text-sm text-white">
                                </div>
                                <div class="sm:col-span-2">
                                    <input type="number" step="any" :name="`items[${idx}][quantity]`" x-model.number="it.quantity" min="0.01" required
                                           class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-800 text-sm text-white">
                                </div>
                                <div class="sm:col-span-4">
                                    <input type="number" step="any" :name="`items[${idx}][unit_price]`" x-model.number="it.unit_price" min="0" required
                                           class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-800 text-sm text-white">
                                </div>
                                <div class="sm:col-span-12">
                                    <textarea :name="`items[${idx}][description]`" x-model="it.description" rows="2" placeholder="Deskripsi spesifikasi teknis / fitur detail (opsional)"
                                              class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-800 text-xs text-white"></textarea>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Calculation Summary -->
            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 flex justify-end">
                <div class="w-full max-w-xs space-y-2 text-sm">
                    <div class="flex justify-between text-slate-400">
                        <span>Subtotal</span>
                        <span class="text-white font-medium" x-text="formatRupiah(calculateSubtotal())"></span>
                    </div>
                    <div class="flex justify-between text-slate-400" x-show="calculateDiscount() > 0">
                        <span>Diskon</span>
                        <span class="text-rose-400 font-medium" x-text="'- ' + formatRupiah(calculateDiscount())"></span>
                    </div>
                    <div class="flex justify-between text-slate-400" x-show="taxRate > 0">
                        <span>Pajak</span>
                        <span class="text-white font-medium" x-text="'+ ' + formatRupiah(calculateTax())"></span>
                    </div>
                    <div class="flex justify-between text-base font-bold text-white pt-2 border-t border-slate-800">
                        <span>Total Penawaran</span>
                        <span class="text-blue-400" x-text="formatRupiah(calculateTotal())"></span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-4 border-t border-slate-800">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Catatan Tambahan</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('notes', $quotation->notes) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Syarat &amp; Ketentuan</label>
                    <textarea name="terms" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('terms', $quotation->terms) }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800">
                <a href="{{ route('admin.quotations.show', $quotation) }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-medium">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium shadow-lg shadow-blue-500/20">
                    Simpan Perubahan Quotation
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
