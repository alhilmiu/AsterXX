@extends('layouts.admin')

@section('title', 'Edit Artikel — ' . $post->title)
@section('header', 'Edit Artikel Blog')

@section('content')
<div class="max-w-4xl space-y-6">
    <nav class="text-xs text-slate-400 flex items-center gap-1.5">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.posts.index') }}" class="hover:text-white">Blog Posts</a>
        <span>/</span>
        <span class="text-blue-400 font-medium">{{ $post->title }}</span>
    </nav>

    <form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data" class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Judul Artikel *</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Slug URL *</label>
                <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white font-mono">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Kategori Blog</label>
                <select name="category_id" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $post->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Status Publikasi *</label>
                <select name="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}" {{ old('status', $post->status->value ?? $post->status) === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tanggal Publikasi</label>
                <input type="datetime-local" name="published_at" value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Ringkasan / Excerpt</label>
            <textarea name="excerpt" rows="2" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('excerpt', $post->excerpt) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Isi Konten Artikel *</label>
            <textarea name="body" rows="12" required class="w-full px-4 py-3 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white leading-relaxed">{{ old('body', $post->body) }}</textarea>
        </div>

        @php $selectedTagIds = $post->tags->pluck('id')->toArray(); @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Pilih Tags</label>
                <div class="flex flex-wrap gap-2 p-3 rounded-xl bg-slate-900 border border-slate-800 max-h-32 overflow-y-auto">
                    @foreach($tags as $tag)
                        <label class="inline-flex items-center gap-1.5 text-xs text-slate-300 cursor-pointer">
                            <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}" {{ in_array($tag->id, $selectedTagIds) ? 'checked' : '' }} class="rounded bg-slate-950 border-slate-700 text-blue-600">
                            <span>#{{ $tag->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tambah Tags Baru (Pisahkan koma)</label>
                <input type="text" name="new_tags" placeholder="TagBaru1, TagBaru2"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-center pt-4 border-t border-slate-800">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Ganti Featured Image</label>
                <input type="file" name="featured_file" accept="image/*"
                       class="w-full px-4 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs text-slate-300 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white">
            </div>
            @if($post->featuredMedia)
                <div class="flex items-center gap-3">
                    <img src="{{ $post->featuredMedia->url }}" alt="" class="w-20 h-14 rounded-lg object-cover border border-slate-800">
                    <span class="text-xs text-slate-400">Featured image aktif</span>
                </div>
            @endif
        </div>

        <div class="pt-4 border-t border-slate-800 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs text-slate-400 mb-1">SEO Meta Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title', $post->seo_title) }}" maxlength="190"
                       class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">SEO Meta Description</label>
                <input type="text" name="seo_description" value="{{ old('seo_description', $post->seo_description) }}" maxlength="320"
                       class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
            <a href="{{ route('admin.posts.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 text-sm font-medium">Kembali</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold shadow-lg shadow-blue-600/25">
                Simpan Perubahan Artikel
            </button>
        </div>
    </form>
</div>
@endsection
