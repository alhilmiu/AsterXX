@extends('layouts.admin')

@section('title', 'Role & Permission Management')
@section('header', 'Manajemen Role & Permission (RBAC)')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="text-xs text-slate-400 mb-1 flex items-center gap-1.5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
                <span>/</span>
                <a href="{{ route('admin.users.index') }}" class="hover:text-white">Users</a>
                <span>/</span>
                <span class="text-blue-400 font-medium">Role &amp; Permission</span>
            </nav>
            <p class="text-sm text-slate-400">Kelola 6 role utama PRD serta hak akses granular per modul (Spatie Laravel Permission).</p>
        </div>

        @can('manage roles')
            <a href="{{ route('admin.roles.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium shadow-lg shadow-blue-500/20 flex items-center gap-2 shrink-0">
                + Tambah Role Kustom
            </a>
        @endcan
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($roles as $role)
            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 flex flex-col justify-between space-y-5">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-white">{{ $role->name }}</h3>
                        @if($role->is_core)
                            <span class="px-2.5 py-0.5 rounded-full bg-blue-500/10 border border-blue-500/20 text-[11px] font-semibold text-blue-400">
                                Baseline PRD
                            </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-4 text-xs text-slate-400">
                        <span>{{ $role->users_count }} Pengguna</span>
                        <span>&bull;</span>
                        <span>{{ $role->permissions->count() }} Permissions</span>
                    </div>

                    <div class="flex flex-wrap gap-1.5 pt-2 max-h-28 overflow-y-auto">
                        @foreach($role->permissions->take(10) as $perm)
                            <span class="px-2 py-0.5 rounded bg-slate-900 border border-slate-800 text-[11px] text-slate-300">
                                {{ $perm->name }}
                            </span>
                        @endforeach
                        @if($role->permissions->count() > 10)
                            <span class="px-2 py-0.5 rounded bg-blue-500/10 text-[11px] text-blue-400 font-semibold">
                                +{{ $role->permissions->count() - 10 }} lainnya
                            </span>
                        @endif
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-800 flex items-center justify-between">
                    @can('manage roles')
                        <a href="{{ route('admin.roles.edit', $role) }}" class="text-xs font-semibold text-blue-400 hover:text-blue-300">
                            Atur Permission &rarr;
                        </a>
                        @if(!$role->is_core && $role->users_count === 0)
                            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Hapus role ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-rose-400 hover:text-rose-300">Hapus</button>
                            </form>
                        @endif
                    @endcan
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
