@extends('layouts.admin')

@section('title', 'Tulis Artikel Blog Baru')
@section('header', 'Tulis Artikel Blog')

@section('content')
<div class="max-w-4xl space-y-6">
    <nav class="text-xs text-slate-400 flex items-center gap-1.5">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.posts.index') }}" class="hover:text-white">Blog Posts</a>
        <span>/</span>
        <span class="text-blue-400 font-medium">Tulis Artikel</span>
    </nav>

    <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Judul Artikel *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Strategi Membangun Website Korporasi Berkonversi Tinggi"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Slug URL (Kosongkan untuk otomatis)</label>
                <input type="text" name="slug" value="{{ old('slug') }}" placeholder="strategi-membangun-website"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white font-mono">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Kategori Blog</label>
                <select name="category_id" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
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
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tanggal Publikasi</label>
                <input type="datetime-local" name="published_at" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Ringkasan / Excerpt</label>
            <textarea name="excerpt" rows="2" placeholder="Ringkasan singkat artikel yang tampil di daftar blog..."
                      class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('excerpt') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Isi Konten Artikel *</label>
            <textarea name="body" rows="12" required placeholder="Tuliskan konten lengkap artikel di sini..."
                      class="w-full px-4 py-3 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white leading-relaxed">{{ old('body') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Pilih Tags</label>
                <div class="flex flex-wrap gap-2 p-3 rounded-xl bg-slate-900 border border-slate-800 max-h-32 overflow-y-auto">
                    @forelse($tags as $tag)
                        <label class="inline-flex items-center gap-1.5 text-xs text-slate-300 cursor-pointer">
                            <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}" class="rounded bg-slate-950 border-slate-700 text-blue-600">
                            <span>#{{ $tag->name }}</span>
                        </label>
                    @empty
                        <span class="text-xs text-slate-500">Belum ada tag.</span>
                    @endforelse
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tambah Tags Baru (Pisahkan dengan koma)</label>
                <input type="text" name="new_tags" value="{{ old('new_tags') }}" placeholder="Laravel, Web Design, Keamanan"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Featured Image Artikel</label>
            <input type="file" name="featured_file" accept="image/*"
                   class="w-full px-4 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs text-slate-300 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white">
        </div>

        <!-- SEO Metadata -->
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
            <a href="{{ route('admin.posts.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 text-sm font-medium">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold shadow-lg shadow-blue-600/25">
                Simpan Artikel
            </button>
        </div>
    </form>
</div>
@endsection
