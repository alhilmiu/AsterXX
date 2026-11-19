@extends('layouts.admin')

@section('title', 'Manajemen Pengeluaran')
@section('header', 'Pengeluaran & Laporan Biaya Operasional')

@section('content')
<div class="space-y-6" x-data="{ showCatModal: false }">
    <!-- Breadcrumb & Header Info -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="text-xs text-slate-400 mb-1 flex items-center gap-1.5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
                <span>/</span>
                <span class="text-blue-400 font-medium">Pengeluaran</span>
            </nav>
            <p class="text-sm text-slate-400">Kelola transaksi pengeluaran operasional, proyek, dan laporan biaya sesuai periode.</p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            @can('create expenses')
                <button type="button" @click="showCatModal = true" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 text-xs font-medium transition-colors">
                    + Kategori Baru
                </button>
                <a href="{{ route('admin.expenses.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium transition-all shadow-lg shadow-blue-500/20 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Catat Pengeluaran
                </a>
            @endcan
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-5">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Sesuai Filter</span>
            <p class="text-2xl font-bold text-white mt-2">Rp {{ number_format((float) $filteredTotal, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">Akumulasi seluruh status pada filter aktif</p>
        </div>
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-5">
            <span class="text-xs font-semibold uppercase tracking-wider text-emerald-400">Pengeluaran Disetujui (Valid)</span>
            <p class="text-2xl font-bold text-emerald-400 mt-2">Rp {{ number_format((float) $approvedTotal, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">Dihitung ke dalam laporan kas keluar</p>
        </div>
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-5">
            <span class="text-xs font-semibold uppercase tracking-wider text-amber-400">Menunggu Persetujuan</span>
            <p class="text-2xl font-bold text-amber-400 mt-2">Rp {{ number_format((float) $pendingTotal, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">Transaksi berstatus Pending</p>
        </div>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('admin.expenses.index') }}" class="bg-slate-950 border border-slate-800 rounded-2xl p-5 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-semibold uppercase text-slate-400 mb-1">Pencarian</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nomor EXP atau deskripsi..."
                       class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-[11px] font-semibold uppercase text-slate-400 mb-1">Kategori</label>
                <select name="category_id" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold uppercase text-slate-400 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}" {{ request('status') === $st->value ? 'selected' : '' }}>
                            {{ $st->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold uppercase text-slate-400 mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-[11px] font-semibold uppercase text-slate-400 mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white focus:outline-none focus:border-blue-500">
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-800/80">
            <div class="flex items-center gap-3">
                <select name="project_id" class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 text-xs text-slate-300 focus:outline-none focus:border-blue-500">
                    <option value="">Semua Proyek</option>
                    @foreach($projects as $proj)
                        <option value="{{ $proj->id }}" {{ (string) request('project_id') === (string) $proj->id ? 'selected' : '' }}>
                            {{ $proj->project_code }} — {{ $proj->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.expenses.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-xs text-slate-400 hover:text-white transition-colors">
                    Reset
                </a>
                <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold transition-colors">
                    Terapkan Filter
                </button>
            </div>
        </div>
    </form>

    <!-- Main Expenses Table -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">No. Pengeluaran</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Kategori &amp; Deskripsi</th>
                        <th class="px-6 py-4">Order / Proyek</th>
                        <th class="px-6 py-4">Nominal</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Pencatat</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($expenses as $exp)
                        <tr class="hover:bg-slate-900/40 transition-colors">
                            <td class="px-6 py-4 font-mono text-xs text-blue-400 font-semibold">
                                <a href="{{ route('admin.expenses.show', $exp) }}" class="hover:underline">
                                    {{ $exp->expense_number }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-300 whitespace-nowrap">
                                {{ $exp->expense_date ? $exp->expense_date->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-2 py-0.5 rounded bg-slate-800 text-blue-300 text-[11px] font-medium mb-1">
                                    {{ $exp->category->name ?? '-' }}
                                </span>
                                <p class="text-white text-xs line-clamp-2 max-w-xs">{{ $exp->description }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                @if($exp->project)
                                    <span class="block text-slate-300">{{ $exp->project->project_code }}</span>
                                @endif
                                @if($exp->order)
                                    <span class="block text-slate-400">{{ $exp->order->order_number }}</span>
                                @endif
                                @if(!$exp->project && !$exp->order)
                                    <span>Operasional Umum</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-semibold text-white whitespace-nowrap">
                                Rp {{ number_format((float) $exp->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                @php $stVal = $exp->status->value ?? (string) $exp->status; @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                    @if($stVal === 'approved') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                                    @elseif($stVal === 'pending') bg-amber-500/10 text-amber-400 border border-amber-500/20
                                    @elseif($stVal === 'rejected') bg-rose-500/10 text-rose-400 border border-rose-500/20
                                    @else bg-slate-800 text-slate-400 border border-slate-700 @endif">
                                    {{ $exp->status->label() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                {{ $exp->recordedBy->name ?? 'System' }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.expenses.show', $exp) }}" class="text-xs text-blue-400 hover:text-blue-300 font-medium">Detail</a>
                                @can('edit expenses')
                                    <a href="{{ route('admin.expenses.edit', $exp) }}" class="text-xs text-slate-400 hover:text-white font-medium">Edit</a>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-500">
                                Belum ada catatan transaksi pengeluaran. Klik <strong>Catat Pengeluaran</strong> untuk menambahkan data baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($expenses->hasPages())
            <div class="p-4 border-t border-slate-800 bg-slate-900/30">
                {{ $expenses->links() }}
            </div>
        @endif
    </div>

    <!-- Expense Report Breakdown by Category -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-white">Laporan Rekapitulasi Pengeluaran per Kategori (Status: Disetujui)</h3>
                <p class="text-xs text-slate-400">Ringkasan pengeluaran valid berdasarkan kategori biaya</p>
            </div>
        </div>

        @if($categoryReport->isEmpty())
            <p class="text-xs text-slate-500 py-4">Belum ada pengeluaran berstatus Disetujui pada periode ini.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($categoryReport as $rep)
                    <div class="p-4 rounded-xl bg-slate-900/70 border border-slate-800 space-y-1">
                        <div class="flex items-center justify-between text-xs text-slate-400">
                            <span>{{ $rep->category->name ?? 'Kategori' }}</span>
                            <span class="font-mono">{{ $rep->total_count }} transaksi</span>
                        </div>
                        <p class="text-base font-bold text-white">Rp {{ number_format((float) $rep->total_amount, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Modal Tambah Kategori Pengeluaran -->
    <div x-show="showCatModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
        <div @click.away="showCatModal = false" class="bg-slate-900 border border-slate-800 rounded-2xl max-w-md w-full p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-white">Tambah Kategori Pengeluaran</h3>
                <button type="button" @click="showCatModal = false" class="text-slate-400 hover:text-white">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.expenses.categories.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">Nama Kategori *</label>
                    <input type="text" name="name" required placeholder="Contoh: Cloud Server & Hosting"
                           class="w-full px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1">Deskripsi</label>
                    <textarea name="description" rows="2" placeholder="Keterangan kategori pengeluaran..."
                              class="w-full px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showCatModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-xs text-slate-300">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-xs font-semibold text-white">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
