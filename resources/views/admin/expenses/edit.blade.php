@extends('layouts.admin')

@section('title', 'Edit Pengeluaran ' . $expense->expense_number)
@section('header', 'Edit Transaksi Pengeluaran')

@section('content')
<div class="max-w-3xl space-y-6">
    <nav class="text-xs text-slate-400 flex items-center gap-1.5">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.expenses.index') }}" class="hover:text-white">Pengeluaran</a>
        <span>/</span>
        <a href="{{ route('admin.expenses.show', $expense) }}" class="hover:text-white">{{ $expense->expense_number }}</a>
        <span>/</span>
        <span class="text-blue-400 font-medium">Edit</span>
    </nav>

    <form method="POST" action="{{ route('admin.expenses.update', $expense) }}" enctype="multipart/form-data" class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Kategori Pengeluaran *</label>
                <select name="expense_category_id" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('expense_category_id', $expense->expense_category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tanggal Pengeluaran *</label>
                <input type="date" name="expense_date" value="{{ old('expense_date', $expense->expense_date ? $expense->expense_date->format('Y-m-d') : '') }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nominal (IDR) *</label>
                <input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount', $expense->amount) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Status *</label>
                <select name="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}" {{ old('status', $expense->status->value ?? $expense->status) === $st->value ? 'selected' : '' }}>
                            {{ $st->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Order Terkait (Opsional)</label>
                <select name="order_id" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                    <option value="">-- Tidak Terkait Order --</option>
                    @foreach($orders as $ord)
                        <option value="{{ $ord->id }}" {{ old('order_id', $expense->order_id) == $ord->id ? 'selected' : '' }}>
                            {{ $ord->order_number }} — {{ $ord->client->name ?? '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Proyek Terkait (Opsional)</label>
                <select name="project_id" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                    <option value="">-- Tidak Terkait Proyek --</option>
                    @foreach($projects as $proj)
                        <option value="{{ $proj->id }}" {{ old('project_id', $expense->project_id) == $proj->id ? 'selected' : '' }}>
                            {{ $proj->project_code }} — {{ $proj->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Deskripsi &amp; Rincian *</label>
            <textarea name="description" rows="4" required
                      class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">{{ old('description', $expense->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Ganti / Unggah Bukti Pengeluaran (Opsional)</label>
            <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.webp,.pdf"
                   class="w-full px-4 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs text-slate-300 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500">
        </div>

        <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
            <a href="{{ route('admin.expenses.show', $expense) }}" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 text-sm font-medium">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold shadow-lg shadow-blue-600/25">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
