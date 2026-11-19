@extends('layouts.admin')

@section('title', 'Tambah Role Baru')
@section('header', 'Buat Role & Hak Akses Baru')

@section('content')
<div class="max-w-4xl space-y-6">
    <nav class="text-xs text-slate-400 flex items-center gap-1.5">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.roles.index') }}" class="hover:text-white">Role &amp; Permission</a>
        <span>/</span>
        <span class="text-blue-400 font-medium">Tambah Baru</span>
    </nav>

    <form method="POST" action="{{ route('admin.roles.store') }}" class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        @csrf

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Role *</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Quality Assurance"
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
        </div>

        <div class="space-y-4">
            <h3 class="text-sm font-bold text-white">Pilih Hak Akses (Permissions)</h3>
            @foreach($groupedPermissions as $groupName => $perms)
                <div class="p-4 rounded-xl bg-slate-900/60 border border-slate-800 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-blue-400">{{ $groupName }}</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                        @foreach($perms as $perm)
                            <label class="flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" class="rounded bg-slate-950 border-slate-700 text-blue-600">
                                <span>{{ $perm->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
            <a href="{{ route('admin.roles.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 text-sm font-medium">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold">Simpan Role</button>
        </div>
    </form>
</div>
@endsection
