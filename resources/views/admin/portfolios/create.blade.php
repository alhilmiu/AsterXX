@extends('layouts.admin')

@section('title', 'Tambah Portofolio Baru')
@section('header', 'Tambah Proyek Portofolio')

@section('content')
<div class="max-w-4xl space-y-6">
    <nav class="text-xs text-slate-400 flex items-center gap-1.5">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.portfolios.index') }}" class="hover:text-white">Portofolio</a>
        <span>/</span>
        <span class="text-blue-400 font-medium">Tambah Baru</span>
    </nav>

    <form method="POST" action="{{ route('admin.portfolios.store') }}" enctype="multipart/form-data" class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Proyek *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Sistem ERP & Portal Korporat"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Slug URL (Kosongkan untuk otomatis)</label>
                <input type="text" name="slug" value="{{ old('slug') }}" placeholder="sistem-erp-portal-korporat"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white font-mono">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Klien (Sesuai Izin Publikasi)</label>
                <input type="text" name="client_label" value="{{ old('client_label') }}" placeholder="Contoh: PT Nusantara Logistik"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Kategori Proyek</label>
                <input type="text" name="category" value="{{ old('category', 'Web Application') }}" placeholder="Web Application / Company Profile"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tahun Proyek</label>
                <input type="number" name="project_year" value="{{ old('project_year', date('Y')) }}" min="2000" max="2100"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">URL Proyek Live (Opsional)</label>
                <input type="url" name="project_url" value="{{ old('project_url') }}" placeholder="https://..."
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Status Publikasi *</label>
                <select name="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}" {{ old('status', 'published') === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Ringkasan Proyek</label>
            <textarea name="summary" rows="3" placeholder="Ringkasan singkat mengenai proyek..."
                      class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('summary') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tantangan / Latar Belakang Masalah</label>
                <textarea name="challenge" rows="4" placeholder="Masalah bisnis yang dihadapi klien..."
                          class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('challenge') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Solusi yang Dirancang</label>
                <textarea name="solution" rows="4" placeholder="Solusi arsitektur dan implementasi dari AsterX..."
                          class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('solution') }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Fitur Utama (1 baris 1 fitur)</label>
                <textarea name="features_text" rows="4" placeholder="Dashboard Analitik Real-time&#10;Manajemen Inventori Multi-Cabang"
                          class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-xs text-white font-mono">{{ old('features_text') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Teknologi yang Digunakan (1 baris 1 teknologi)</label>
                <textarea name="technologies_text" rows="4" placeholder="Laravel 13&#10;Tailwind CSS&#10;MySQL&#10;Alpine.js"
                          class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-xs text-white font-mono">{{ old('technologies_text') }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-4 border-t border-slate-800">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Thumbnail / Cover Image</label>
                <input type="file" name="cover_file" accept="image/*"
                       class="w-full px-4 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs text-slate-300 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Galeri Screenshot (Dapat pilih banyak file)</label>
                <input type="file" name="gallery_files[]" accept="image/*" multiple
                       class="w-full px-4 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs text-slate-300 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600 file:text-white">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs text-slate-400 mb-1">SEO Meta Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title') }}" maxlength="190"
                       class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">SEO Meta Description</label>
                <input type="text" name="seo_description" value="{{ old('seo_description') }}" maxlength="320"
                       class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
            <a href="{{ route('admin.portfolios.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 text-sm font-medium">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold shadow-lg shadow-blue-600/25">
                Simpan Portofolio
            </button>
        </div>
    </form>
</div>
@endsection
