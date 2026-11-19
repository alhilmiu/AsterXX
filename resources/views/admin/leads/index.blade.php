@extends('layouts.admin')

@section('title', 'Manajemen Leads')
@section('header', 'Daftar Calon Klien / Leads')

@section('content')
<div class="space-y-6">
    <!-- Header Actions & Search -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.leads.index') }}" class="flex items-center gap-3 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, perusahaan..."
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

        <a href="{{ route('admin.leads.create') }}" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium transition-all shadow-lg shadow-blue-500/20 flex items-center gap-2 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Lead Baru
        </a>
    </div>

    <!-- Table Container -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Nomor Lead</th>
                        <th class="px-6 py-4">Kontak / Klien</th>
                        <th class="px-6 py-4">Layanan Diminati</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">PIC Ditugaskan</th>
                        <th class="px-6 py-4">Tanggal Masuk</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($leads as $lead)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="px-6 py-4 font-mono text-xs text-blue-400 font-medium">
                                <a href="{{ route('admin.leads.show', $lead) }}" class="hover:underline">
                                    {{ $lead->lead_number }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-white">{{ $lead->name }}</p>
                                <p class="text-xs text-slate-400">{{ $lead->email }} {{ $lead->phone ? '&bull; ' . $lead->phone : '' }}</p>
                                @if($lead->company)
                                    <span class="inline-block mt-1 text-[11px] text-slate-400 px-1.5 py-0.5 rounded bg-slate-800">
                                        {{ $lead->company }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-300">
                                {{ $lead->serviceInterest->name ?? 'Layanan Umum' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium 
                                    @if($lead->status->value === 'new') bg-blue-500/10 text-blue-400 border border-blue-500/20
                                    @elseif($lead->status->value === 'won') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                                    @elseif($lead->status->value === 'lost') bg-rose-500/10 text-rose-400 border border-rose-500/20
                                    @else bg-amber-500/10 text-amber-400 border border-amber-500/20 @endif">
                                    {{ $lead->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                {{ $lead->assignedUser->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                {{ $lead->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.leads.show', $lead) }}" class="text-xs text-blue-400 hover:text-blue-300 font-medium">
                                    Detail
                                </a>
                                <a href="{{ route('admin.leads.edit', $lead) }}" class="text-xs text-slate-400 hover:text-white font-medium">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                Belum ada data leads ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($leads->hasPages())
            <div class="p-4 border-t border-slate-800 bg-slate-900/30">
                {{ $leads->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
