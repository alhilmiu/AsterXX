@extends('layouts.admin')

@section('title', 'Buat Invoice Baru')
@section('header', 'Buat Tagihan Invoice Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    items: [
        { name: '', description: '', quantity: 1, unit: 'unit', unit_price: 0 }
    ],
    discountType: '',
    discountValue: 0,
    taxRate: 0,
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
    <a href="{{ route('admin.invoices.index') }}" class="text-sm text-slate-400 hover:text-white flex items-center gap-1.5">
        &larr; Kembali ke Daftar Invoices
    </a>

    <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('admin.invoices.store') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Pilih Klien *</label>
                    <select name="client_id" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                        <option value="">-- Pilih Klien --</option>
                        @foreach($clients as $c)
                            <option value="{{ $c->id }}" {{ old('client_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->client_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Order Terkait (Opsional)</label>
                    <select name="order_id" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                        <option value="">-- Tanpa Order / Tagihan Langsung --</option>
                        @foreach($orders as $ord)
                            <option value="{{ $ord->id }}" {{ old('order_id') == $ord->id ? 'selected' : '' }}>
                                {{ $ord->order_number }} — {{ $ord->client->name ?? '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Tanggal Terbit</label>
                    <input type="date" name="issue_date" value="{{ old('issue_date', now()->format('Y-m-d')) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Jatuh Tempo</label>
                    <input type="date" name="due_date" value="{{ old('due_date', now()->addDays(14)->format('Y-m-d')) }}"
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

            <div class="pt-6 border-t border-slate-800 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-300">Rincian Item Tagihan *</h3>
                    <button type="button" @click="addItem()" class="text-xs text-blue-400 hover:text-blue-300 font-medium">+ Tambah Item</button>
                </div>

                <div class="space-y-4">
                    <template x-for="(it, idx) in items" :key="idx">
                        <div class="p-4 rounded-xl bg-slate-900/60 border border-slate-800 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-mono text-slate-500" x-text="'Item #' + (idx + 1)"></span>
                                <button type="button" @click="removeItem(idx)" x-show="items.length > 1" class="text-xs text-rose-400">Hapus</button>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                <div class="sm:col-span-6">
                                    <input type="text" :name="`items[${idx}][name]`" x-model="it.name" placeholder="Nama item tagihan" required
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
                                    <textarea :name="`items[${idx}][description]`" x-model="it.description" rows="2" placeholder="Keterangan tambahan (opsional)"
                                              class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-800 text-xs text-white"></textarea>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 flex justify-end">
                <div class="w-full max-w-xs space-y-2 text-sm">
                    <div class="flex justify-between text-slate-400">
                        <span>Subtotal</span>
                        <span class="text-white font-medium" x-text="formatRupiah(calculateSubtotal())"></span>
                    </div>
                    <div class="flex justify-between text-base font-bold text-white pt-2 border-t border-slate-800">
                        <span>Total Tagihan</span>
                        <span class="text-blue-400" x-text="formatRupiah(calculateTotal())"></span>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
                <a href="{{ route('admin.invoices.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-800 text-slate-300 text-sm font-medium">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium shadow-lg shadow-blue-500/20">
                    Terbitkan Invoice
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
