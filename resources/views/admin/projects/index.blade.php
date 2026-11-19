@extends('layouts.admin')

@section('title', 'Manajemen Proyek')
@section('header', 'Daftar Pengerjaan Proyek')

@section('content')
<div class="space-y-6">
    <!-- Header Actions & Search -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.projects.index') }}" class="flex items-center gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nomor proyek, nama, klien..."
                   class="px-4 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 w-full sm:w-72">
            
            <select name="status" class="px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                <option value="">Semua Status</option>
                @foreach($statuses as $st)
                    <option value="{{ $st->value }}" {{ request('status') === $st->value ? 'selected' : '' }}>
                        {{ $st->label() }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium transition-colors">
                Filter
            </button>
        </form>
    </div>

    <!-- Table Container -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Nomor Proyek</th>
                        <th class="px-6 py-4">Nama Proyek</th>
                        <th class="px-6 py-4">Klien</th>
                        <th class="px-6 py-4">Project Manager</th>
                        <th class="px-6 py-4">Progress (%)</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Target Deadline</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($projects as $p)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="px-6 py-4 font-mono text-xs text-blue-400 font-medium">
                                <a href="{{ route('admin.projects.show', $p) }}" class="hover:underline">
                                    {{ $p->project_number }}
                                </a>
                            </td>
                            <td class="px-6 py-4 font-medium text-white">
                                {{ $p->name }}
                            </td>
                            <td class="px-6 py-4 text-slate-300">
                                {{ $p->order->client->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                {{ $p->projectManager->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="w-32">
                                    <div class="flex items-center justify-between text-xs font-semibold text-slate-300 mb-1">
                                        <span>{{ number_format($p->progress, 0) }}%</span>
                                        <span class="text-[10px] text-slate-500 font-normal">({{ $p->progress_mode->label() }})</span>
                                    </div>
                                    <div class="w-full bg-slate-800 rounded-full h-2 overflow-hidden">
                                        <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: {{ min(100, $p->progress) }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium 
                                    @if($p->status->value === 'pending') bg-amber-500/10 text-amber-400 border border-amber-500/20
                                    @elseif($p->status->value === 'active') bg-blue-500/10 text-blue-400 border border-blue-500/20
                                    @elseif($p->status->value === 'on_hold') bg-slate-800 text-slate-400
                                    @elseif($p->status->value === 'completed') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                                    @else bg-rose-500/10 text-rose-400 border border-rose-500/20 @endif">
                                    {{ $p->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                {{ $p->due_date ? $p->due_date->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.projects.show', $p) }}" class="text-xs text-blue-400 hover:text-blue-300 font-medium">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-500">
                                Belum ada data proyek pengerjaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($projects->hasPages())
            <div class="p-4 border-t border-slate-800 bg-slate-900/30">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
