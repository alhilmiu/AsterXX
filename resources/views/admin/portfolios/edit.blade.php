@extends('layouts.admin')

@section('title', 'Edit Portofolio — ' . $portfolio->title)
@section('header', 'Edit Portofolio & Galeri Proyek')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <nav class="text-xs text-slate-400 flex items-center gap-1.5">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
            <span>/</span>
            <a href="{{ route('admin.portfolios.index') }}" class="hover:text-white">Portofolio</a>
            <span>/</span>
            <span class="text-blue-400 font-medium">{{ $portfolio->title }}</span>
        </nav>

        @if(($portfolio->status->value ?? $portfolio->status) === 'published')
            <a href="{{ route('portfolio.show', $portfolio->slug) }}" target="_blank" class="text-xs text-blue-400 hover:text-blue-300 font-medium">
                Lihat Studi Kasus Publik &rarr;
            </a>
        @endif
    </div>

    <!-- 1. Form Edit Portofolio -->
    <form method="POST" action="{{ route('admin.portfolios.update', $portfolio) }}" enctype="multipart/form-data" class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Proyek *</label>
                <input type="text" name="title" value="{{ old('title', $portfolio->title) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Slug URL *</label>
                <input type="text" name="slug" value="{{ old('slug', $portfolio->slug) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white font-mono">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Klien</label>
                <input type="text" name="client_label" value="{{ old('client_label', $portfolio->client_label) }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Kategori</label>
                <input type="text" name="category" value="{{ old('category', $portfolio->category) }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tahun Proyek</label>
                <input type="number" name="project_year" value="{{ old('project_year', $portfolio->project_year) }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">URL Proyek</label>
                <input type="url" name="project_url" value="{{ old('project_url', $portfolio->project_url) }}"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Status Publikasi *</label>
                <select name="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}" {{ old('status', $portfolio->status->value ?? $portfolio->status) === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Ringkasan Proyek</label>
            <textarea name="summary" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('summary', $portfolio->summary) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tantangan / Masalah</label>
                <textarea name="challenge" rows="4" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('challenge', $portfolio->challenge) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Solusi</label>
                <textarea name="solution" rows="4" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('solution', $portfolio->solution) }}</textarea>
            </div>
        </div>

        @php
            $featuresText = is_array($portfolio->features) ? implode("\n", $portfolio->features) : '';
            $techText = is_array($portfolio->technologies) ? implode("\n", $portfolio->technologies) : '';
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Fitur Utama (1 per baris)</label>
                <textarea name="features_text" rows="4" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-xs text-white font-mono">{{ old('features_text', $featuresText) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Teknologi (1 per baris)</label>
                <textarea name="technologies_text" rows="4" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-xs text-white font-mono">{{ old('technologies_text', $techText) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-center pt-4 border-t border-slate-800">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Ganti Cover Image</label>
                <input type="file" name="cover_file" accept="image/*"
                       class="w-full px-4 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs text-slate-300 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white">
            </div>
            @if($portfolio->coverMedia)
                <div class="flex items-center gap-3">
                    <img src="{{ $portfolio->coverMedia->url }}" alt="" class="w-20 h-14 rounded-lg object-cover border border-slate-800">
                    <span class="text-xs text-slate-400">Cover aktif</span>
                </div>
            @endif
        </div>

        <div class="pt-4 border-t border-slate-800 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs text-slate-400 mb-1">SEO Meta Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title', $portfolio->seo_title) }}" maxlength="190"
                       class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">SEO Meta Description</label>
                <input type="text" name="seo_description" value="{{ old('seo_description', $portfolio->seo_description) }}" maxlength="320"
                       class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold shadow-lg shadow-blue-600/25">
                Simpan Perubahan Portofolio
            </button>
        </div>
    </form>

    <!-- 2. Portfolio Gallery Management (portfolio_images) -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        <div>
            <h3 class="text-base font-bold text-white">Galeri Screenshot Proyek (`portfolio_images`)</h3>
            <p class="text-xs text-slate-400 mt-1">Unggah tangkapan layar proyek, atur urutan tampil, alt text, dan caption.</p>
        </div>

        <!-- Existing Gallery Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($portfolio->portfolioImages as $img)
                <div class="p-4 rounded-2xl bg-slate-900/70 border border-slate-800 space-y-3">
                    @if($img->media)
                        <img src="{{ $img->media->url }}" alt="{{ $img->alt_text }}" class="w-full h-40 object-cover rounded-xl border border-slate-800">
                    @endif
                    <form method="POST" action="{{ route('admin.portfolios.gallery.update', [$portfolio, $img]) }}" class="space-y-2">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-[11px] text-slate-400">Caption</label>
                            <input type="text" name="caption" value="{{ $img->caption }}" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-800 text-xs text-white">
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <div class="col-span-2">
                                <label class="block text-[11px] text-slate-400">Alt Text</label>
                                <input type="text" name="alt_text" value="{{ $img->alt_text }}" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-800 text-xs text-white">
                            </div>
                            <div>
                                <label class="block text-[11px] text-slate-400">Urutan</label>
                                <input type="number" name="sort_order" value="{{ $img->sort_order }}" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-800 text-xs text-white">
                            </div>
                        </div>
                        <button type="submit" class="w-full py-1.5 rounded-lg bg-blue-600/20 hover:bg-blue-600/30 text-blue-400 text-xs font-semibold">
                            Simpan Urutan &amp; Caption
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.portfolios.gallery.destroy', [$portfolio, $img]) }}" onsubmit="return confirm('Hapus gambar ini dari galeri?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 text-xs">
                            Hapus Gambar
                        </button>
                    </form>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-xs text-slate-500 border border-dashed border-slate-800 rounded-xl">
                    Belum ada gambar pada galeri proyek ini.
                </div>
            @endforelse
        </div>

        <!-- Upload Gallery Form -->
        <form method="POST" action="{{ route('admin.portfolios.gallery.store', $portfolio) }}" enctype="multipart/form-data" class="p-5 rounded-2xl bg-slate-900/40 border border-slate-800 space-y-4">
            @csrf
            <h4 class="text-sm font-bold text-blue-400">+ Unggah Gambar Galeri Baru</h4>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Pilih File Gambar (Bisa Multiple) *</label>
                    <input type="file" name="gallery_files[]" accept="image/*" multiple required
                           class="w-full px-3 py-1.5 rounded-xl bg-slate-950 border border-slate-800 text-xs text-slate-300 file:mr-3 file:py-1 file:px-2.5 file:rounded file:border-0 file:bg-blue-600 file:text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Caption Default</label>
                    <input type="text" name="caption" placeholder="Tampilan Dashboard..."
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-800 text-xs text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Alt Text SEO</label>
                    <input type="text" name="alt_text" placeholder="{{ $portfolio->title }}"
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-800 text-xs text-white">
                </div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">
                    Unggah ke Galeri
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
