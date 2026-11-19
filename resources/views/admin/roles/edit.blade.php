@extends('layouts.admin')

@section('title', 'Edit Role — ' . $role->name)
@section('header', 'Konfigurasi Permission Role: ' . $role->name)

@section('content')
<div class="max-w-4xl space-y-6">
    <nav class="text-xs text-slate-400 flex items-center gap-1.5">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.roles.index') }}" class="hover:text-white">Role &amp; Permission</a>
        <span>/</span>
        <span class="text-blue-400 font-medium">{{ $role->name }}</span>
    </nav>

    <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Role *</label>
            <input type="text" name="name" value="{{ old('name', $role->name) }}" {{ $isCore ? 'readonly' : 'required' }}
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white {{ $isCore ? 'opacity-70 cursor-not-allowed' : '' }}">
            @if($isCore)
                <p class="text-[11px] text-slate-500 mt-1">Nama role baseline PRD dikunci untuk menjaga kompatibilitas sistem.</p>
            @endif
        </div>

        <div class="space-y-4">
            <h3 class="text-sm font-bold text-white">Daftar Permission per Modul</h3>
            @foreach($groupedPermissions as $groupName => $perms)
                <div class="p-4 rounded-xl bg-slate-900/60 border border-slate-800 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-blue-400">{{ $groupName }}</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5">
                        @foreach($perms as $perm)
                            <label class="flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
                                <input type="checkbox" name="permissions[]" value="{{ $perm->name }}"
                                       {{ in_array($perm->name, $rolePermissions) ? 'checked' : '' }}
                                       {{ $role->name === 'Super Admin' ? 'checked disabled' : '' }}
                                       class="rounded bg-slate-950 border-slate-700 text-blue-600">
                                <span>{{ $perm->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
            <a href="{{ route('admin.roles.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 text-sm font-medium">Kembali</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold">Simpan Permission</button>
        </div>
    </form>
</div>
@endsection
