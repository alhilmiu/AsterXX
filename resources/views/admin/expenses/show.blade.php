@extends('layouts.admin')

@section('title', 'Detail Pengeluaran ' . $expense->expense_number)
@section('header', 'Detail Transaksi Pengeluaran')

@section('content')
<div class="space-y-6">
    <!-- Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <nav class="text-xs text-slate-400 flex items-center gap-1.5">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
            <span>/</span>
            <a href="{{ route('admin.expenses.index') }}" class="hover:text-white">Pengeluaran</a>
            <span>/</span>
            <span class="text-blue-400 font-mono">{{ $expense->expense_number }}</span>
        </nav>

        <div class="flex items-center gap-3">
            @can('edit expenses')
                <a href="{{ route('admin.expenses.edit', $expense) }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-white transition-colors">
                    Edit Transaksi
                </a>
            @endcan
            @can('delete expenses')
                @if(($expense->status->value ?? $expense->status) !== 'voided')
                    <form method="POST" action="{{ route('admin.expenses.destroy', $expense) }}" onsubmit="return confirm('Batalkan (Void) pengeluaran ini? Histori tetap tersimpan untuk audit.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/20 text-xs font-semibold text-rose-400 transition-colors">
                            Void / Batalkan
                        </button>
                    </form>
                @endif
            @endcan
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-800">
                <div>
                    <span class="text-xs font-mono text-blue-400">{{ $expense->expense_number }}</span>
                    <h2 class="text-2xl font-bold text-white mt-1">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</h2>
                </div>
                <div>
                    @php $stVal = $expense->status->value ?? (string) $expense->status; @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                        @if($stVal === 'approved') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                        @elseif($stVal === 'pending') bg-amber-500/10 text-amber-400 border border-amber-500/20
                        @elseif($stVal === 'rejected') bg-rose-500/10 text-rose-400 border border-rose-500/20
                        @else bg-slate-800 text-slate-400 border border-slate-700 @endif">
                        {{ $expense->status->label() }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-xs text-slate-500 block">Kategori Biaya</span>
                    <span class="font-medium text-white">{{ $expense->category->name ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Tanggal Transaksi</span>
                    <span class="font-medium text-white">{{ $expense->expense_date ? $expense->expense_date->format('d F Y') : '-' }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Order Terkait</span>
                    @if($expense->order)
                        <a href="{{ route('admin.orders.show', $expense->order) }}" class="text-blue-400 hover:underline font-mono text-xs">
                            {{ $expense->order->order_number }}
                        </a>
                    @else
                        <span class="text-slate-400">-</span>
                    @endif
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Proyek Terkait</span>
                    @if($expense->project)
                        <a href="{{ route('admin.projects.show', $expense->project) }}" class="text-blue-400 hover:underline font-mono text-xs">
                            {{ $expense->project->project_code }} — {{ $expense->project->name }}
                        </a>
                    @else
                        <span class="text-slate-400">-</span>
                    @endif
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Dicatat Oleh</span>
                    <span class="text-slate-300">{{ $expense->recordedBy->name ?? 'System' }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-500 block">Disetujui Oleh</span>
                    <span class="text-slate-300">
                        {{ $expense->approvedBy->name ?? '-' }}
                        @if($expense->approved_at)
                            <span class="text-xs text-slate-500">({{ $expense->approved_at->format('d M Y H:i') }})</span>
                        @endif
                    </span>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-800">
                <span class="text-xs text-slate-500 block mb-2">Deskripsi &amp; Keterangan</span>
                <p class="text-sm text-slate-200 whitespace-pre-line leading-relaxed">{{ $expense->description }}</p>
            </div>

            @if($expense->proofMedia)
                <div class="pt-4 border-t border-slate-800 space-y-3">
                    <span class="text-xs text-slate-500 block">Lampiran Bukti Pengeluaran</span>
                    <div class="flex items-center justify-between p-4 rounded-xl bg-slate-900 border border-slate-800">
                        <div class="text-xs">
                            <p class="font-medium text-white">{{ $expense->proofMedia->original_name }}</p>
                            <p class="text-slate-400">{{ strtoupper($expense->proofMedia->extension) }} &bull; {{ number_format($expense->proofMedia->size / 1024, 1) }} KB</p>
                        </div>
                        <a href="{{ $expense->proofMedia->url }}" target="_blank" class="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-medium">
                            Lihat Bukti
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar Status Action & Activity History -->
        <div class="space-y-6">
            @can('approve expenses')
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                    <h3 class="text-sm font-semibold text-white">Verifikasi &amp; Status</h3>
                    <form method="POST" action="{{ route('admin.expenses.status', $expense) }}" class="space-y-3">
                        @csrf
                        <select name="status" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-sm text-white">
                            @foreach($statuses as $st)
                                <option value="{{ $st->value }}" {{ ($expense->status->value ?? $expense->status) === $st->value ? 'selected' : '' }}>
                                    {{ $st->label() }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-xs font-semibold text-white transition-colors">
                            Perbarui Status
                        </button>
                    </form>
                </div>
            @endcan

            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
                <h3 class="text-sm font-semibold text-white">Riwayat Aktivitas Audit</h3>
                @if($activities->isEmpty())
                    <p class="text-xs text-slate-500">Belum ada log perubahan.</p>
                @else
                    <div class="space-y-3">
                        @foreach($activities as $act)
                            <div class="text-xs border-l-2 border-blue-500/40 pl-3 py-1 space-y-0.5">
                                <p class="text-slate-200">{{ $act->description }}</p>
                                <p class="text-[11px] text-slate-500">{{ $act->user->name ?? 'System' }} &bull; {{ $act->created_at ? $act->created_at->format('d M Y H:i') : '' }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
