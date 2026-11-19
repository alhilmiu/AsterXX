@extends('layouts.admin')

@section('title', 'Edit Pengguna — ' . $user->name)
@section('header', 'Edit Pengguna & Role')

@section('content')
<div class="max-w-2xl space-y-6">
    <nav class="text-xs text-slate-400 flex items-center gap-1.5">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.users.index') }}" class="hover:text-white">Users</a>
        <span>/</span>
        <span class="text-blue-400 font-medium">{{ $user->name }}</span>
    </nav>

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="bg-slate-950 border border-slate-800 rounded-2xl p-6 sm:p-8 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Lengkap *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Alamat Email *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
        </div>

        @php $currentRole = $user->roles->first()->name ?? ''; @endphp
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Role Pengguna *</label>
            <select name="role" required class="w-full px-4 py-2.5 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ old('role', $currentRole) === $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="p-4 rounded-xl bg-slate-900/60 border border-slate-800 space-y-3">
            <p class="text-xs text-slate-400">Reset Password (Kosongkan apabila tidak ingin mengubah password)</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Password Baru</label>
                    <input type="password" name="password"
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs text-slate-300 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation"
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                </div>
            </div>
        </div>

        <div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-300 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} class="rounded bg-slate-900 border-slate-700 text-blue-600">
                <span>Akun Aktif (Dapat login ke panel admin)</span>
            </label>
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end gap-3">
            <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-300 text-sm font-medium">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-semibold">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
