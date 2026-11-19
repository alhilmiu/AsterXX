@extends('layouts.admin')

@section('title', 'Edit Layanan — ' . $service->name)
@section('header', 'Kelola Layanan & Paket Harga')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <nav class="text-xs text-slate-400 flex items-center gap-1.5">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
            <span>/</span>
            <a href="{{ route('admin.services.index') }}" class="hover:text-white">Layanan</a>
            <span>/</span>
            <span class="text-blue-400 font-medium">{{ $service->name }}</span>
        </nav>

        @if(($service->status->value ?? $service->status) === 'published')
            <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="text-xs text-blue-400 hover:text-blue-300 font-medium">
                Lihat Halaman Publik &rarr;
            </a>
        @endif
    </div>

    <!-- 1. Form Edit Layanan -->
    <form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data" class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <h3 class="text-base font-bold text-white border-b border-slate-800 pb-3">Informasi Utama Layanan</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Layanan *</label>
                <input type="text" name="name" value="{{ old('name', $service->name) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Slug URL *</label>
                <input type="text" name="slug" value="{{ old('slug', $service->slug) }}" required
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white font-mono">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Status Publikasi *</label>
                <select name="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}" {{ old('status', $service->status->value ?? $service->status) === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Urutan Tampil (Sort Order)</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order) }}" min="0"
                       class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Ringkasan Singkat</label>
            <input type="text" name="short_description" value="{{ old('short_description', $service->short_description) }}" maxlength="300"
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Deskripsi Lengkap, Manfaat &amp; Lingkup Pekerjaan</label>
            <textarea name="description" rows="6"
                      class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('description', $service->description) }}</textarea>
        </div>

        @php
            $featuresText = is_array($service->features)
                ? implode("\n", array_map(fn($f) => is_array($f) ? ($f['title'] ?? json_encode($f)) : $f, $service->features))
                : '';
        @endphp
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Daftar Fitur Utama (Satu fitur per baris)</label>
            <textarea name="features_text" rows="5"
                      class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white font-mono">{{ old('features_text', $featuresText) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-center">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Ganti Featured Image (Opsional)</label>
                <input type="file" name="image_file" accept="image/*"
                       class="w-full px-4 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs text-slate-300 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white">
            </div>
            @if($service->imageMedia)
                <div class="flex items-center gap-3">
                    <img src="{{ $service->imageMedia->url }}" alt="" class="w-16 h-16 rounded-xl object-cover border border-slate-800">
                    <span class="text-xs text-slate-400">Gambar aktif saat ini</span>
                </div>
            @endif
        </div>

        <!-- SEO -->
        <div class="pt-5 border-t border-slate-800 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-400 mb-1">SEO Meta Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title', $service->seo_title) }}" maxlength="190"
                       class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-400 mb-1">SEO Meta Description</label>
                <input type="text" name="seo_description" value="{{ old('seo_description', $service->seo_description) }}" maxlength="320"
                       class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold shadow-lg shadow-blue-600/25">
                Simpan Perubahan Layanan
            </button>
        </div>
    </form>

    <!-- 2. Service Packages Section -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        <div>
            <h3 class="text-base font-bold text-white">Paket Harga Layanan (Service Packages)</h3>
            <p class="text-xs text-slate-400 mt-1">Paket aktif pada layanan Published akan otomatis tampil di halaman Detail Layanan dan halaman Harga.</p>
        </div>

        <!-- Existing Packages -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            @forelse($service->packages as $pkg)
                @php
                    $pkgFeatures = is_array($pkg->features)
                        ? implode("\n", array_map(fn($f) => is_array($f) ? ($f['title'] ?? json_encode($f)) : $f, $pkg->features))
                        : '';
                @endphp
                <div class="p-5 rounded-2xl bg-slate-900/70 border border-slate-800 space-y-4">
                    <form method="POST" action="{{ route('admin.services.packages.update', [$service, $pkg]) }}" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="flex items-center justify-between gap-2">
                            <input type="text" name="name" value="{{ $pkg->name }}" required
                                   class="px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-800 text-sm font-bold text-white flex-1">
                            <label class="flex items-center gap-1.5 text-xs text-slate-300">
                                <input type="checkbox" name="is_active" value="1" {{ $pkg->is_active ? 'checked' : '' }} class="rounded bg-slate-950 border-slate-700 text-blue-600">
                                Aktif
                            </label>
                        </div>

                        <div class="grid grid-cols-3 gap-2">
                            <div>
                                <label class="block text-[11px] text-slate-400 mb-1">Tipe Harga</label>
                                <select name="pricing_type" class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-800 text-xs text-white">
                                    @foreach($pricingTypes as $pt)
                                        <option value="{{ $pt->value }}" {{ ($pkg->pricing_type->value ?? $pkg->pricing_type) === $pt->value ? 'selected' : '' }}>
                                            {{ $pt->label() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] text-slate-400 mb-1">Harga (IDR)</label>
                                <input type="number" step="0.01" name="price" value="{{ $pkg->price }}"
                                       class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-800 text-xs text-white">
                            </div>
                            <div>
                                <label class="block text-[11px] text-slate-400 mb-1">Urutan</label>
                                <input type="number" name="sort_order" value="{{ $pkg->sort_order }}"
                                       class="w-full px-2.5 py-1.5 rounded-lg bg-slate-950 border border-slate-800 text-xs text-white">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Deskripsi Paket</label>
                            <input type="text" name="description" value="{{ $pkg->description }}"
                                   class="w-full px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-800 text-xs text-white">
                        </div>

                        <div>
                            <label class="block text-[11px] text-slate-400 mb-1">Fitur Paket (1 baris 1 fitur)</label>
                            <textarea name="features_text" rows="3"
                                      class="w-full px-3 py-1.5 rounded-lg bg-slate-950 border border-slate-800 text-xs text-white font-mono">{{ $pkgFeatures }}</textarea>
                        </div>

                        <div class="flex items-center justify-between pt-2">
                            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold">
                                Update Paket
                            </button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('admin.services.packages.destroy', [$service, $pkg]) }}" onsubmit="return confirm('Hapus paket ini?')" class="border-t border-slate-800 pt-2 flex justify-end">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-rose-400 hover:text-rose-300">Hapus Paket</button>
                    </form>
                </div>
            @empty
                <div class="col-span-full py-6 text-center text-xs text-slate-500 border border-dashed border-slate-800 rounded-xl">
                    Belum ada paket harga pada layanan ini. Tambahkan paket baru melalui formulir di bawah.
                </div>
            @endforelse
        </div>

        <!-- Add New Package Form -->
        <form method="POST" action="{{ route('admin.services.packages.store', $service) }}" class="p-5 rounded-2xl bg-slate-900/40 border border-slate-800 space-y-4">
            @csrf
            <h4 class="text-sm font-bold text-blue-400">+ Tambah Paket Harga Baru</h4>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-xs text-slate-400 mb-1">Nama Paket *</label>
                    <input type="text" name="name" required placeholder="Contoh: Paket Business / Corporate"
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Tipe Harga *</label>
                    <select name="pricing_type" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                        @foreach($pricingTypes as $pt)
                            <option value="{{ $pt->value }}">{{ $pt->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Harga (IDR)</label>
                    <input type="number" step="0.01" name="price" placeholder="5000000"
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Deskripsi Singkat Paket</label>
                    <input type="text" name="description" placeholder="Cocok untuk perusahaan menengah..."
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Fitur Paket (1 baris 1 fitur)</label>
                    <textarea name="features_text" rows="2" placeholder="Hingga 10 Halaman&#10;Integrasi CMS Admin"
                              class="w-full px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-800 text-xs text-white font-mono"></textarea>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold">
                    Tambahkan Paket
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
