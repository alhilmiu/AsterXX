@extends('layouts.admin')

@section('title', 'Edit Lead ' . $lead->lead_number)
@section('header', 'Edit Data Lead #' . $lead->lead_number)

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <a href="{{ route('admin.leads.show', $lead) }}" class="text-sm text-slate-400 hover:text-white flex items-center gap-1.5">
        &larr; Kembali ke Detail Lead
    </a>

    <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 shadow-sm">
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 text-sm">
                Harap periksa kembali isian formulir Anda.
            </div>
        @endif

        <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', $lead->name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Alamat Email *</label>
                    <input type="email" name="email" value="{{ old('email', $lead->email) }}" required
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nomor Telepon / WA</label>
                    <input type="text" name="phone" value="{{ old('phone', $lead->phone) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nama Perusahaan / Organisasi</label>
                    <input type="text" name="company" value="{{ old('company', $lead->company) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Layanan yang Diminati</label>
                    <select name="service_interest_id" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                        <option value="">-- Pilih Layanan --</option>
                        @foreach($services as $srv)
                            <option value="{{ $srv->id }}" {{ old('service_interest_id', $lead->service_interest_id) == $srv->id ? 'selected' : '' }}>
                                {{ $srv->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Estimasi Anggaran / Budget</label>
                    <input type="text" name="budget_range" value="{{ old('budget_range', $lead->budget_range) }}"
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Sumber Lead *</label>
                    <select name="source" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                        @foreach($sources as $src)
                            <option value="{{ $src->value }}" {{ old('source', $lead->source->value) === $src->value ? 'selected' : '' }}>
                                {{ $src->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Status Lead *</label>
                    <select name="status" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                        @foreach($statuses as $st)
                            <option value="{{ $st->value }}" {{ old('status', $lead->status->value) === $st->value ? 'selected' : '' }}>
                                {{ $st->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">PIC Sales / Assigned User</label>
                    <select name="assigned_to" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                        <option value="">-- Belum Ditugaskan --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ old('assigned_to', $lead->assigned_to) == $u->id ? 'selected' : '' }}>
                                {{ $u->name }} ({{ $u->email }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Pesan atau Kebutuhan Klien</label>
                <textarea name="message" rows="4" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">{{ old('message', $lead->message) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Catatan Internal</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">{{ old('notes', $lead->notes) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800">
                <a href="{{ route('admin.leads.show', $lead) }}" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-medium transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium transition-all shadow-lg shadow-blue-500/20">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
