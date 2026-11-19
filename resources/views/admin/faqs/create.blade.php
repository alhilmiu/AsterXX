@extends('layouts.admin')

@section('title', 'Tambah FAQ Baru')
@section('header', 'Tambah Pertanyaan FAQ')

@section('content')
<div class="max-w-3xl space-y-6">
    <nav class="text-xs text-slate-400 flex items-center gap-1.5">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.faqs.index') }}" class="hover:text-white">FAQ</a>
        <span>/</span>
        <span class="text-blue-400 font-medium">Tambah Baru</span>
    </nav>

    <form method="POST" action="{{ route('admin.faqs.store') }}" class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        @csrf

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Pertanyaan *</label>
            <input type="text" name="question" value="{{ old('question') }}" required placeholder="Contoh: Berapa lama waktu pengerjaan website di AsterX Solution?"
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Jawaban Lengkap *</label>
            <textarea name="answer" rows="5" required placeholder="Tuliskan jawaban yang jelas dan informatif..."
                      class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('answer') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Kategori</label>
                <input type="text" name="category" value="{{ old('category', 'Umum') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Status Publikasi *</label>
                <select name="status" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}" {{ old('status', 'published') === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 1) }}" min="0"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
            <a href="{{ route('admin.faqs.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 text-sm font-medium">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold">Simpan FAQ</button>
        </div>
    </form>
</div>
@endsection
