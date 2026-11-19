@extends('layouts.admin')

@section('title', 'Pengaturan Sistem & Website')
@section('header', 'Pengaturan Sistem & Konfigurasi Website')

@section('content')
<div class="max-w-5xl space-y-6" x-data="{ section: 'general' }">
    <!-- Breadcrumb & Section Navigation -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="text-xs text-slate-400 mb-1 flex items-center gap-1.5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
                <span>/</span>
                <span class="text-blue-400 font-medium">Pengaturan</span>
            </nav>
            <p class="text-sm text-slate-400">Kelola konfigurasi identitas perusahaan, logo resmi, kontak publik, SEO, dan parameter keuangan.</p>
        </div>
    </div>

    <!-- Category Tabs -->
    <div class="flex flex-wrap gap-2 border-b border-slate-800 pb-4">
        <button type="button" @click="section = 'general'" :class="section === 'general' ? 'bg-blue-600 text-white' : 'bg-slate-950 text-slate-400 border border-slate-800'" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all">
            1. General &amp; Branding
        </button>
        <button type="button" @click="section = 'company'" :class="section === 'company' ? 'bg-blue-600 text-white' : 'bg-slate-950 text-slate-400 border border-slate-800'" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all">
            2. Informasi Perusahaan &amp; Sosial Media
        </button>
        <button type="button" @click="section = 'contact'" :class="section === 'contact' ? 'bg-blue-600 text-white' : 'bg-slate-950 text-slate-400 border border-slate-800'" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all">
            3. Pengaturan Kontak &amp; WhatsApp
        </button>
        <button type="button" @click="section = 'seo'" :class="section === 'seo' ? 'bg-blue-600 text-white' : 'bg-slate-950 text-slate-400 border border-slate-800'" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all">
            4. SEO &amp; Indexing
        </button>
        <button type="button" @click="section = 'finance'" :class="section === 'finance' ? 'bg-blue-600 text-white' : 'bg-slate-950 text-slate-400 border border-slate-800'" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all">
            5. Parameter Keuangan &amp; Pajak
        </button>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <!-- 1. GENERAL & BRANDING -->
        <div x-show="section === 'general'" class="space-y-6">
            <h3 class="text-base font-bold text-white border-b border-slate-800 pb-3">General &amp; Official Branding</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Website / Perusahaan *</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $settings['company_name'] ?? 'AsterX Solution') }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tagline Resmi</label>
                    <input type="text" name="company_tagline" value="{{ old('company_tagline', $settings['company_tagline'] ?? 'Truly Made for You.') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Mata Uang Default</label>
                    <input type="text" name="default_currency" value="{{ old('default_currency', $settings['default_currency'] ?? 'IDR') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Timezone Aplikasi</label>
                    <input type="text" name="timezone" value="{{ old('timezone', $settings['timezone'] ?? 'Asia/Jakarta') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white font-mono">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Deskripsi Singkat Perusahaan (Footer)</label>
                <textarea name="company_description" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('company_description', $settings['company_description'] ?? 'Digital agency profesional yang membangun website berkualitas tinggi untuk bisnis Anda.') }}</textarea>
            </div>

            <!-- Official Logo & Favicon Preview -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-slate-800">
                <div class="p-4 rounded-xl bg-slate-900 border border-slate-800 space-y-3">
                    <span class="text-xs font-semibold text-slate-300 block">Logo Utama Website</span>
                    <div class="p-4 rounded-lg bg-slate-950 flex items-center justify-center h-20">
                        @if(!empty($settings['logo_light']))
                            <img src="{{ asset('storage/' . $settings['logo_light']) }}" alt="Logo" class="h-10 w-auto object-contain">
                        @else
                            <img src="{{ asset('images/logo-asterx.png') }}" alt="Official AsterX Logo" class="h-10 w-auto object-contain">
                        @endif
                    </div>
                    <input type="file" name="logo_light_file" accept="image/*"
                           class="w-full text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-800 file:text-slate-200">
                </div>

                <div class="p-4 rounded-xl bg-slate-900 border border-slate-800 space-y-3">
                    <span class="text-xs font-semibold text-slate-300 block">Favicon Website</span>
                    <div class="p-4 rounded-lg bg-slate-950 flex items-center justify-center h-20">
                        @if(!empty($settings['favicon']))
                            <img src="{{ asset('storage/' . $settings['favicon']) }}" alt="Favicon" class="h-10 w-10 object-contain">
                        @else
                            <img src="{{ asset('images/favicon-asterx.png') }}" alt="Official AsterX Favicon" class="h-10 w-10 object-contain">
                        @endif
                    </div>
                    <input type="file" name="favicon_file" accept="image/*"
                           class="w-full text-xs text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-800 file:text-slate-200">
                </div>
            </div>
        </div>

        <!-- 2. COMPANY INFORMATION & SOCIAL MEDIA -->
        <div x-show="section === 'company'" x-cloak class="space-y-6">
            <h3 class="text-base font-bold text-white border-b border-slate-800 pb-3">Informasi Perusahaan &amp; Sosial Media</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Email Resmi Perusahaan</label>
                    <input type="email" name="company_email" value="{{ old('company_email', $settings['company_email'] ?? '') }}" placeholder="hello@asterx.dev"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nomor Telepon Kantor</label>
                    <input type="text" name="company_phone" value="{{ old('company_phone', $settings['company_phone'] ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Kota / Provinsi</label>
                    <input type="text" name="company_city" value="{{ old('company_city', $settings['company_city'] ?? '') }}" placeholder="Jakarta, Indonesia"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Alamat Lengkap</label>
                    <input type="text" name="company_address" value="{{ old('company_address', $settings['company_address'] ?? '') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Instagram URL</label>
                    <input type="url" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram'] ?? '') }}" placeholder="https://instagram.com/..."
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">LinkedIn URL</label>
                    <input type="url" name="social_linkedin" value="{{ old('social_linkedin', $settings['social_linkedin'] ?? '') }}" placeholder="https://linkedin.com/company/..."
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">Facebook URL</label>
                    <input type="url" name="social_facebook" value="{{ old('social_facebook', $settings['social_facebook'] ?? '') }}"
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-400 mb-1">TikTok / YouTube URL</label>
                    <input type="url" name="social_tiktok" value="{{ old('social_tiktok', $settings['social_tiktok'] ?? '') }}"
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
            </div>
        </div>

        <!-- 3. CONTACT SETTINGS -->
        <div x-show="section === 'contact'" x-cloak class="space-y-6">
            <h3 class="text-base font-bold text-white border-b border-slate-800 pb-3">Pengaturan Kontak &amp; Integrasi WhatsApp</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nomor WhatsApp Konsultasi (Format: 628xxx)</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}" placeholder="6281234567890"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white font-mono">
                    <p class="text-[11px] text-slate-500 mt-1">Digunakan pada tombol WhatsApp mengambang &amp; footer website publik.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Email Penerima Notifikasi Form Kontak</label>
                    <input type="email" name="contact_form_recipient" value="{{ old('contact_form_recipient', $settings['contact_form_recipient'] ?? '') }}" placeholder="admin@asterx.dev"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
            </div>
        </div>

        <!-- 4. SEO SETTINGS -->
        <div x-show="section === 'seo'" x-cloak class="space-y-6">
            <h3 class="text-base font-bold text-white border-b border-slate-800 pb-3">Pengaturan SEO Default &amp; Sitemap</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Default Meta Title</label>
                    <input type="text" name="seo_meta_title" value="{{ old('seo_meta_title', $settings['seo_meta_title'] ?? 'AsterX Solution — Truly Made for You.') }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Default Meta Description</label>
                    <textarea name="seo_meta_description" rows="3"
                              class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">{{ old('seo_meta_description', $settings['seo_meta_description'] ?? '') }}</textarea>
                </div>
                <div class="p-4 rounded-xl bg-slate-900/70 border border-slate-800 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-white">Dynamic XML Sitemap</p>
                        <p class="text-[11px] text-slate-400">Otomatis menyertakan seluruh halaman, layanan, portofolio, dan blog berstatus Published.</p>
                    </div>
                    <a href="{{ route('sitemap') }}" target="_blank" class="px-3.5 py-1.5 rounded-lg bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-mono">
                        /sitemap.xml &nearr;
                    </a>
                </div>
            </div>
        </div>

        <!-- 5. FINANCE SETTINGS -->
        <div x-show="section === 'finance'" x-cloak class="space-y-6">
            <h3 class="text-base font-bold text-white border-b border-slate-800 pb-3">Parameter Keuangan, Pajak &amp; Jatuh Tempo</h3>

            <div class="space-y-4">
                <label class="inline-flex items-center gap-2.5 text-sm text-slate-200 cursor-pointer">
                    <input type="checkbox" name="tax_enabled" value="1" {{ ($settings['tax_enabled'] ?? '0') == '1' ? 'checked' : '' }} class="rounded bg-slate-900 border-slate-700 text-blue-600">
                    <span>Aktifkan Perhitungan Pajak (PPN) Default pada Dokumen Transaksi</span>
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-2">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Tarif Pajak Default (%)</label>
                        <input type="number" step="0.01" name="tax_rate" value="{{ old('tax_rate', $settings['tax_rate'] ?? '11') }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Jatuh Tempo Invoice (Hari)</label>
                        <input type="number" name="invoice_due_days" value="{{ old('invoice_due_days', $settings['invoice_due_days'] ?? '14') }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Masa Berlaku Quotation (Hari)</label>
                        <input type="number" name="quotation_valid_days" value="{{ old('quotation_valid_days', $settings['quotation_valid_days'] ?? '30') }}"
                               class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                    </div>
                </div>
            </div>
        </div>

        <div class="pt-5 border-t border-slate-800 flex items-center justify-end">
            @can('edit settings')
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold shadow-lg shadow-blue-600/25">
                    Simpan Seluruh Pengaturan
                </button>
            @endcan
        </div>
    </form>
</div>
@endsection
