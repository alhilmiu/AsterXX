@extends('layouts.admin')

@section('title', 'Tambah Layanan Baru')
@section('header', 'Tambah Layanan Digital')

@section('content')
<div class="max-w-4xl space-y-6">
    <nav class="text-xs text-slate-400 flex items-center gap-1.5">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.services.index') }}" class="hover:text-white">Layanan</a>
        <span>/</span>
        <span class="text-blue-400 font-medium">Tambah Baru</span>
    </nav>

    <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Layanan *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Custom Web Application"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Slug URL (Kosongkan untuk otomatis)</label>
                <input type="text" name="slug" value="{{ old('slug') }}" placeholder="custom-web-application"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white font-mono focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Status Publikasi *</label>
                <select name="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}" {{ old('status', 'published') === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Urutan Tampil (Sort Order)</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Ringkasan Singkat (Short Description)</label>
            <input type="text" name="short_description" value="{{ old('short_description') }}" maxlength="300" placeholder="Ringkasan 1-2 kalimat untuk kartu layanan di homepage..."
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Deskripsi Lengkap, Manfaat, Masalah yang Diselesaikan &amp; Lingkup Pekerjaan</label>
            <textarea name="description" rows="6" placeholder="Jelaskan secara menyeluruh manfaat layanan, solusi teknis, target pengguna, serta ruang lingkup pengerjaan..."
                      class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Daftar Fitur / Cakupan Utama (Satu fitur per baris)</label>
            <textarea name="features_text" rows="5" placeholder="Desain UI/UX Responsif&#10;Arsitektur Backend Laravel Modern&#10;Optimasi Kecepatan & SEO Dasar&#10;Garansi Maintenance & Support"
                      class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white font-mono">{{ old('features_text') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Featured Image Layanan (Opsional)</label>
            <input type="file" name="image_file" accept="image/*"
                   class="w-full px-4 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs text-slate-300 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white">
        </div>

        <!-- SEO Section -->
        <div class="pt-5 border-t border-slate-800 space-y-4">
            <h3 class="text-sm font-bold text-white">Pengaturan Metadata SEO</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1">SEO Meta Title</label>
                    <input type="text" name="seo_title" value="{{ old('seo_title') }}" maxlength="190"
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1">SEO Meta Description</label>
                    <input type="text" name="seo_description" value="{{ old('seo_description') }}" maxlength="320"
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 flex items-center justify-end gap-3">
            <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 text-sm font-medium">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold shadow-lg shadow-blue-600/25">
                Simpan &amp; Lanjut Kelola Paket
            </button>
        </div>
    </form>
</div>
@endsection
