@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Overview Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Top KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-5">
        <!-- Revenue Card -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pendapatan</span>
                <span class="p-2 rounded-xl bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="text-xl font-bold text-white mb-1">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <p class="text-xs text-slate-400">Invoice lunas terbayar</p>
        </div>

        <!-- Pending Invoices -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Piutang / Pending</span>
                <span class="p-2 rounded-xl bg-amber-500/10 text-amber-400 border border-amber-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="text-xl font-bold text-white mb-1">
                Rp {{ number_format($pendingRevenue, 0, ',', '.') }}
            </div>
            <p class="text-xs text-slate-400">Tagihan belum lunas</p>
        </div>

        <!-- Total Expenses -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pengeluaran</span>
                <span class="p-2 rounded-xl bg-rose-500/10 text-rose-400 border border-rose-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                </span>
            </div>
            <div class="text-xl font-bold text-white mb-1">
                Rp {{ number_format($totalExpenses, 0, ',', '.') }}
            </div>
            <p class="text-xs text-slate-400">Biaya operasional disetujui</p>
        </div>

        <!-- Active Projects -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Proyek &amp; Klien</span>
                <span class="p-2 rounded-xl bg-blue-500/10 text-blue-400 border border-blue-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </span>
            </div>
            <div class="text-xl font-bold text-white mb-1">
                {{ $activeProjects }} <span class="text-xs font-normal text-blue-400">({{ $totalClients }} klien)</span>
            </div>
            <p class="text-xs text-slate-400">Proyek aktif dikerjakan</p>
        </div>

        <!-- Leads & Conversion -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Leads Masuk</span>
                <span class="p-2 rounded-xl bg-purple-500/10 text-purple-400 border border-purple-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
            </div>
            <div class="text-xl font-bold text-white mb-1">
                {{ $totalLeads }} <span class="text-xs font-normal text-purple-400">({{ $newLeads }} baru)</span>
            </div>
            <p class="text-xs text-slate-400">Total prospek masuk</p>
        </div>
    </div>

    <!-- Financial Summary Chart & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-slate-950 border border-slate-800 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="font-semibold text-white">Ringkasan Keuangan</h2>
                    <p class="text-xs text-slate-400">Perbandingan pendapatan terbayar, piutang, dan pengeluaran</p>
                </div>
            </div>
            <div class="h-56">
                <canvas id="financialChart"
                        role="img"
                        aria-label="Grafik Ringkasan Keuangan: Pendapatan Lunas, Piutang, dan Pengeluaran Disetujui"
                        data-revenue="{{ (float) $totalRevenue }}"
                        data-pending="{{ (float) $pendingRevenue }}"
                        data-expenses="{{ (float) $totalExpenses }}"></canvas>
            </div>
        </div>

        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 shadow-sm flex flex-col justify-between space-y-4">
            <div>
                <h2 class="font-semibold text-white mb-1">Aksi Cepat</h2>
                <p class="text-xs text-slate-400 mb-4">Pintasan manajemen operasional harian</p>
                <div class="space-y-2.5">
                    <a href="{{ route('admin.leads.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-800 text-xs font-medium text-slate-200 transition-colors">
                        <span>Kelola Prospek &amp; Leads</span>
                        <span class="text-blue-400">&rarr;</span>
                    </a>
                    <a href="{{ route('admin.quotations.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-800 text-xs font-medium text-slate-200 transition-colors">
                        <span>Buat &amp; Pantau Quotation</span>
                        <span class="text-blue-400">&rarr;</span>
                    </a>
                    <a href="{{ route('admin.invoices.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-800 text-xs font-medium text-slate-200 transition-colors">
                        <span>Manajemen Invoice &amp; Tagihan</span>
                        <span class="text-blue-400">&rarr;</span>
                    </a>
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-slate-900 hover:bg-slate-800 border border-slate-800 text-xs font-medium text-slate-200 transition-colors">
                        <span>Pengaturan Profil Website</span>
                        <span class="text-blue-400">&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Middle Section: Recent Leads & Overdue Invoices -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Leads Table -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-semibold text-white">Leads Terbaru</h2>
                <a href="{{ route('admin.leads.index') }}" class="text-xs text-blue-400 hover:text-blue-300 font-medium">Lihat Semua &rarr;</a>
            </div>

            @if($recentLeads->isEmpty())
                <div class="text-center py-8 text-slate-400 text-sm">
                    Belum ada data leads masuk.
                </div>
            @else
                <div class="divide-y divide-slate-800">
                    @foreach($recentLeads as $lead)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-white">{{ $lead->name }}</p>
                                <p class="text-xs text-slate-400">{{ $lead->company ?? 'Perorangan' }} &bull; {{ $lead->serviceInterest->name ?? 'Layanan Umum' }}</p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                    {{ $lead->status->label() ?? $lead->status }}
                                </span>
                                <p class="text-[11px] text-slate-400 mt-1">{{ $lead->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Overdue Invoices Table -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-semibold text-white">Invoice Jatuh Tempo / Belum Lunas</h2>
                <a href="{{ route('admin.invoices.index') }}" class="text-xs text-blue-400 hover:text-blue-300 font-medium">Lihat Semua &rarr;</a>
            </div>

            @if($overdueInvoices->isEmpty())
                <div class="text-center py-8 text-slate-400 text-sm">
                    Tidak ada invoice jatuh tempo.
                </div>
            @else
                <div class="divide-y divide-slate-800">
                    @foreach($overdueInvoices as $inv)
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-white">{{ $inv->invoice_number }}</p>
                                <p class="text-xs text-slate-400">{{ $inv->client->name ?? '-' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-rose-400">Rp {{ number_format($inv->amount_due, 0, ',', '.') }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Jatuh Tempo: {{ $inv->due_date ? $inv->due_date->format('d M Y') : '-' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Recent System Activity -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 shadow-sm">
        <h2 class="font-semibold text-white mb-5">Log Aktivitas Terbaru</h2>
        @if($recentActivities->isEmpty())
            <div class="text-center py-6 text-slate-400 text-sm">
                Belum ada rekaman aktivitas sistem.
            </div>
        @else
            <div class="space-y-4">
                @foreach($recentActivities as $act)
                    <div class="flex items-start gap-4 text-sm">
                        <div class="w-2 h-2 rounded-full bg-blue-500 mt-2 shrink-0"></div>
                        <div class="flex-1">
                            <span class="text-slate-300 font-medium">{{ $act->user->name ?? 'System' }}</span>
                            <span class="text-slate-400">&mdash; {{ $act->description }}</span>
                        </div>
                        <div class="text-xs text-slate-400 shrink-0">
                            {{ $act->created_at->diffForHumans() }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
@vite('resources/js/admin-dashboard.js')
@endpush
