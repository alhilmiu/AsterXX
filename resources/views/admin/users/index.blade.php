@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('header', 'Manajemen Pengguna & Akses Sistem')

@section('content')
<div class="space-y-6">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="text-xs text-slate-400 mb-1 flex items-center gap-1.5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
                <span>/</span>
                <span class="text-blue-400 font-medium">Users</span>
            </nav>
            <p class="text-sm text-slate-400">Kelola akun tim internal, status aktif, dan penetapan role berdasarkan otorisasi PRD.</p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.roles.index') }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-semibold transition-colors">
                Kelola Role &amp; Permission ({{ $roles->count() }})
            </a>
            @can('create users')
                <a href="{{ route('admin.users.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium shadow-lg shadow-blue-500/20 flex items-center gap-2">
                    + Tambah User
                </a>
            @endcan
        </div>
    </div>

    <!-- Role Summary Pills -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @foreach($roles as $r)
            <div class="p-3.5 rounded-xl bg-slate-950 border border-slate-800 flex flex-col justify-between">
                <span class="text-xs font-bold text-white">{{ $r->name }}</span>
                <span class="text-[11px] text-blue-400 mt-1">{{ $r->permissions_count }} permissions</span>
            </div>
        @endforeach
    </div>

    <!-- Search & Filter -->
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email pengguna..."
               class="px-4 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 w-full sm:w-72">
        <select name="role" class="px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
            <option value="">Semua Role</option>
            @foreach($roles as $r)
                <option value="{{ $r->name }}" {{ request('role') === $r->name ? 'selected' : '' }}>{{ $r->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium">Filter</button>
    </form>

    <!-- Users Table -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Nama &amp; Email</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Status Akun</th>
                        <th class="px-6 py-4">Login Terakhir</th>
                        <th class="px-6 py-4">Terdaftar</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($users as $usr)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-blue-600/20 text-blue-400 border border-blue-500/30 flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ substr($usr->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-white">{{ $usr->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $usr->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @foreach($usr->roles as $role)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                        {{ $role->name }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $usr->is_active ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-rose-500/10 text-rose-400 border border-rose-500/20' }}">
                                    {{ $usr->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                {{ $usr->last_login_at ? $usr->last_login_at->diffForHumans() : 'Belum tercatat' }}
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                {{ $usr->created_at ? $usr->created_at->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                @can('edit users')
                                    <a href="{{ route('admin.users.edit', $usr) }}" class="text-xs text-blue-400 hover:text-blue-300 font-semibold">Edit</a>
                                @endcan
                                @can('delete users')
                                    @if($usr->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $usr) }}" class="inline" onsubmit="return confirm('Nonaktifkan dan arsipkan akun pengguna ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-rose-400 hover:text-rose-300">Nonaktifkan</button>
                                        </form>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-500">Tidak ada pengguna ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="p-4 border-t border-slate-800">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
