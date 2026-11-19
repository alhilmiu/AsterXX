@extends('layouts.admin')

@section('title', 'Detail Proyek ' . $project->project_code)
@section('header', 'Proyek: ' . $project->name)

@section('content')
<div class="space-y-6" x-data="{ taskModal: false, overrideModal: false }">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <a href="{{ route('admin.projects.index') }}" class="text-sm text-slate-400 hover:text-white flex items-center gap-1.5">
            &larr; Kembali ke Daftar Proyek
        </a>

        <div class="flex items-center gap-3">
            @can('override project progress')
                <button type="button" @click="overrideModal = true" class="px-3.5 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs text-white font-medium transition-colors">
                    Override Progress
                </button>
            @endcan

            @can('edit projects')
                <form method="POST" action="{{ route('admin.projects.status', $project) }}" class="flex items-center gap-2">
                    @csrf
                    <select name="status" class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                        @foreach($statuses ?? \App\Enums\ProjectStatus::cases() as $st)
                            <option value="{{ $st->value }}" {{ $project->status->value === $st->value ? 'selected' : '' }}>
                                {{ $st->label() }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs text-white font-medium">
                        Update Status
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <!-- Project Overview Header Card -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-800 pb-6">
            <div>
                <span class="text-xs font-mono uppercase tracking-wider text-blue-400 font-semibold">{{ $project->project_code }}</span>
                <h2 class="text-2xl font-bold text-white mt-1">{{ $project->name }}</h2>
                <p class="text-xs text-slate-400 mt-1">
                    Klien: <span class="text-slate-200 font-medium">{{ $project->order->client->name ?? '-' }}</span> &bull;
                    PM: <span class="text-slate-200 font-medium">{{ $project->projectManager->name ?? 'Belum Ditugaskan' }}</span> &bull;
                    Status: <span class="text-blue-400 font-semibold">{{ $project->status->label() }}</span>
                </p>
            </div>
            <div class="sm:text-right">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Progres</span>
                <div class="flex items-center gap-3 mt-1">
                    <div class="w-36 bg-slate-800 rounded-full h-3 overflow-hidden">
                        <div class="bg-blue-600 h-3 rounded-full transition-all duration-300" style="width: {{ min(100, $project->progress) }}%"></div>
                    </div>
                    <span class="text-xl font-bold text-white font-mono">{{ number_format($project->progress, 0) }}%</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-1">Mode: {{ $project->progress_mode->label() }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs text-slate-400">
            <div>
                <span class="font-semibold text-slate-500 uppercase">Tgl Mulai</span>
                <p class="text-slate-200 mt-0.5 text-sm">{{ $project->start_date ? $project->start_date->format('d M Y') : '-' }}</p>
            </div>
            <div>
                <span class="font-semibold text-slate-500 uppercase">Target Deadline</span>
                <p class="text-slate-200 mt-0.5 text-sm">{{ $project->deadline ? $project->deadline->format('d M Y') : '-' }}</p>
            </div>
            <div>
                <span class="font-semibold text-slate-500 uppercase">Tgl Selesai</span>
                <p class="text-slate-200 mt-0.5 text-sm">{{ $project->completed_at ? $project->completed_at->format('d M Y') : 'Dalam pengerjaan' }}</p>
            </div>
            <div>
                <span class="font-semibold text-slate-500 uppercase">Ref Order</span>
                <p class="mt-0.5 text-sm"><a href="{{ route('admin.orders.show', $project->order_id) }}" class="text-blue-400 hover:underline font-mono">{{ $project->order->order_number ?? '-' }}</a></p>
            </div>
        </div>
    </div>

    <!-- Tasks Management Section -->
    <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 shadow-sm space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-white">Daftar Tugas (Tasks)</h3>
                <p class="text-xs text-slate-400 mt-0.5">Kelola deliverable dan progress setiap task proyek</p>
            </div>
            @can('manage project tasks')
                <button type="button" @click="taskModal = true" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-medium transition-all shadow-lg shadow-blue-500/20 flex items-center gap-1.5">
                    + Tambah Task
                </button>
            @endcan
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-y border-slate-800">
                    <tr>
                        <th class="py-3 px-4">Judul Task</th>
                        <th class="py-3 px-4">Assigned To</th>
                        <th class="py-3 px-4 text-center">Bobot</th>
                        <th class="py-3 px-4 text-center">Prioritas</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Update Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($project->tasks as $t)
                        <tr>
                            <td class="py-4 px-4">
                                <p class="font-medium text-white">{{ $t->title }}</p>
                                @if($t->description)
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $t->description }}</p>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-xs text-slate-300">{{ $t->assignedUser->name ?? '-' }}</td>
                            <td class="py-4 px-4 text-center font-mono text-xs text-slate-300">{{ number_format($t->weight, 0) }}</td>
                            <td class="py-4 px-4 text-center">
                                <span class="text-xs uppercase font-bold text-slate-400">{{ $t->priority->value }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                    @if($t->status->value === 'done') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                                    @elseif($t->status->value === 'in_progress') bg-blue-500/10 text-blue-400 border border-blue-500/20
                                    @elseif($t->status->value === 'review') bg-purple-500/10 text-purple-400 border border-purple-500/20
                                    @else bg-slate-800 text-slate-400 @endif">
                                    {{ $t->status->label() }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right">
                                <form method="POST" action="{{ route('admin.projects.tasks.status', $t) }}" class="inline-flex items-center gap-1.5">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()" class="px-2 py-1 rounded-lg bg-slate-900 border border-slate-700 text-xs text-white">
                                        <option value="todo" {{ $t->status->value === 'todo' ? 'selected' : '' }}>Todo</option>
                                        <option value="in_progress" {{ $t->status->value === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="review" {{ $t->status->value === 'review' ? 'selected' : '' }}>Review</option>
                                        <option value="done" {{ $t->status->value === 'done' ? 'selected' : '' }}>Done</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500 text-xs">
                                Belum ada task tugas pada proyek ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Project Documents & Project Updates -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Project Documents -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-4">
            <h3 class="text-base font-bold text-white">Dokumen Proyek Terkait</h3>
            @can('upload documents')
                <form method="POST" action="{{ route('admin.projects.documents.store', $project) }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2">
                    @csrf
                    <input type="file" name="document_file" required class="flex-1 text-xs text-slate-300 bg-slate-900 border border-slate-800 rounded-xl px-3 py-1.5 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:bg-blue-600 file:text-white">
                    <input type="text" name="description" placeholder="Keterangan dokumen..." class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 text-xs text-white">
                    <button type="submit" class="px-4 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold shrink-0">Unggah</button>
                </form>
            @endcan

            @if($project->documents->isEmpty())
                <p class="text-xs text-slate-500 py-2">Belum ada dokumen terlampir pada proyek ini.</p>
            @else
                <div class="divide-y divide-slate-800">
                    @foreach($project->documents as $doc)
                        <div class="py-2.5 flex items-center justify-between text-xs">
                            <div>
                                <p class="text-white font-medium">{{ $doc->original_name }}</p>
                                <p class="text-slate-400">{{ $doc->description ?: 'Dokumen Proyek' }} &bull; {{ number_format($doc->size / 1024, 1) }} KB</p>
                            </div>
                            <a href="{{ asset('storage/' . $doc->path) }}" target="_blank" class="text-blue-400 hover:underline font-medium">Unduh</a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Project Timeline Logs (Append-Only) -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 shadow-sm space-y-4">
            <h3 class="text-base font-bold text-white">Log Riwayat Progres &amp; Pembaruan</h3>
            @if($project->updates->isEmpty())
                <p class="text-xs text-slate-500">Belum ada catatan pembaruan progres.</p>
            @else
                <div class="space-y-3 max-h-72 overflow-y-auto">
                    @foreach($project->updates as $up)
                        <div class="flex items-start gap-3 text-xs p-3 rounded-xl bg-slate-900/60 border border-slate-800/80">
                            <div class="w-2 h-2 rounded-full bg-blue-500 mt-1.5 shrink-0"></div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-semibold text-slate-200">{{ $up->user->name ?? 'System' }}</span>
                                    <span class="text-slate-500">{{ $up->created_at ? $up->created_at->format('d M Y, H:i') : '' }}</span>
                                </div>
                                <p class="text-slate-300 mt-1 leading-relaxed">{{ $up->content }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Tambah Task -->
    <div x-show="taskModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 max-w-lg w-full space-y-5">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h4 class="font-bold text-white text-base">Tambah Task Proyek</h4>
                <button type="button" @click="taskModal = false" class="text-slate-400 hover:text-white">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.projects.tasks.store', $project) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs uppercase font-semibold text-slate-400 mb-1">Judul Tugas *</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs uppercase font-semibold text-slate-400 mb-1">Assigned To</label>
                        <select name="assigned_to" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                            <option value="">-- Bebas / Tim --</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-semibold text-slate-400 mb-1">Bobot Progres *</label>
                        <input type="number" name="weight" min="1" max="100" value="10" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs uppercase font-semibold text-slate-400 mb-1">Prioritas *</label>
                        <select name="priority" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs uppercase font-semibold text-slate-400 mb-1">Target Selesai</label>
                        <input type="date" name="due_date" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-xs uppercase font-semibold text-slate-400 mb-1">Deskripsi Detail</label>
                    <textarea name="description" rows="3" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-800">
                    <button type="button" @click="taskModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-xs text-white">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 text-xs font-semibold text-white">Simpan Task</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Override Progress -->
    <div x-show="overrideModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 max-w-md w-full space-y-5">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h4 class="font-bold text-white text-base">Override Manual Progress</h4>
                <button type="button" @click="overrideModal = false" class="text-slate-400 hover:text-white">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.projects.override', $project) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs uppercase font-semibold text-slate-400 mb-1">Nilai Progress Baru (%) *</label>
                    <input type="number" name="progress" min="0" max="100" step="any" value="{{ $project->progress }}" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                </div>
                <div>
                    <label class="block text-xs uppercase font-semibold text-slate-400 mb-1">Alasan Override (Audit Trail) *</label>
                    <textarea name="reason" rows="3" required placeholder="Jelaskan alasan mengapa progress diubah secara manual..." class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-3 border-t border-slate-800">
                    <button type="button" @click="overrideModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-xs text-white">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-500 text-xs font-semibold text-white">Simpan Override</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
