<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectTask;
use App\Models\ProjectUpdate;
use App\Models\Document;
use App\Models\User;
use App\Enums\ProjectStatus;
use App\Enums\ProjectProgressMode;
use App\Enums\TaskStatus;
use App\Enums\TaskPriority;
use App\Enums\ProjectUpdateType;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view projects'), 403);

        $query = Project::with(['order.client', 'projectManager'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('project_code', 'like', "%{$s}%")
                  ->orWhere('name', 'like', "%{$s}%")
                  ->orWhereHas('order.client', function ($cq) use ($s) {
                      $cq->where('name', 'like', "%{$s}%");
                  });
            });
        }

        $projects = $query->paginate(15)->withQueryString();
        $statuses = ProjectStatus::cases();

        return view('admin.projects.index', compact('projects', 'statuses'));
    }

    public function show(Request $request, Project $project)
    {
        abort_unless($request->user()->can('view projects'), 403);

        $project->load(['order.client', 'projectManager', 'tasks.assignedUser', 'updates.user', 'expenses', 'documents.uploadedBy']);
        $users = User::where('is_active', true)->orderBy('name')->get();
        $statuses = ProjectStatus::cases();

        return view('admin.projects.show', compact('project', 'users', 'statuses'));
    }

    public function updateStatus(Request $request, Project $project)
    {
        abort_unless($request->user()->can('edit projects'), 403);

        $request->validate(['status' => 'required|string']);

        $status = ProjectStatus::from($request->status);
        $oldStatus = $project->status->value;
        $oldProgress = (float) $project->progress;

        DB::transaction(function () use ($project, $status, $oldStatus, $oldProgress) {
            $updateData = ['status' => $status];
            $newProgress = $oldProgress;

            if ($status === ProjectStatus::Completed && !$project->completed_at) {
                $updateData['completed_at'] = now();
                $updateData['progress'] = 100.00;
                $newProgress = 100.00;
            }

            $project->update($updateData);

            ProjectUpdate::create([
                'project_id'   => $project->id,
                'user_id'      => Auth::id(),
                'update_type'  => ProjectUpdateType::Status,
                'old_status'   => $oldStatus,
                'new_status'   => $status->value,
                'old_progress' => $oldProgress,
                'new_progress' => $newProgress,
                'title'        => 'Perubahan Status Proyek',
                'description'  => "Status proyek diubah dari {$oldStatus} menjadi {$status->label()}",
            ]);

            ActivityLogger::log('project.status_changed', "Status Proyek {$project->project_code} diubah menjadi {$status->label()}", $project);
        });

        return back()->with('success', 'Status proyek berhasil diperbarui.');
    }

    /**
     * Add a task to project
     */
    public function addTask(Request $request, Project $project)
    {
        abort_unless(
            $request->user()->can('manage project tasks') || $request->user()->can('create tasks'),
            403
        );

        $validated = $request->validate([
            'name'        => 'nullable|string|max:190',
            'title'       => 'nullable|string|max:190',
            'assigned_to' => 'nullable|exists:users,id',
            'weight'      => 'required|numeric|min:0.1|max:100',
            'priority'    => 'required|string',
            'due_date'    => 'nullable|date',
            'description' => 'nullable|string',
        ]);

        $taskTitle = trim((string) ($validated['title'] ?? $validated['name'] ?? ''));
        if ($taskTitle === '') {
            return back()->withErrors(['name' => 'Judul task wajib diisi.']);
        }

        DB::transaction(function () use ($project, $validated, $taskTitle) {
            $task = ProjectTask::create([
                'project_id'  => $project->id,
                'title'       => $taskTitle,
                'description' => $validated['description'] ?? null,
                'assigned_to' => $validated['assigned_to'] ?? null,
                'priority'    => $validated['priority'],
                'status'      => TaskStatus::Todo,
                'progress'    => 0,
                'weight'      => $validated['weight'],
                'due_date'    => $validated['due_date'] ?? null,
                'sort_order'  => $project->tasks()->count() + 1,
            ]);

            if ($project->progress_mode === ProjectProgressMode::Automatic) {
                $oldProgress = (float) $project->progress;
                $newProgress = $project->calculateProgressFromTasks();
                $project->update(['progress' => $newProgress]);

                if ($oldProgress != $newProgress) {
                    ProjectUpdate::create([
                        'project_id'   => $project->id,
                        'user_id'      => Auth::id(),
                        'update_type'  => ProjectUpdateType::Progress,
                        'old_status'   => $project->status->value,
                        'new_status'   => $project->status->value,
                        'old_progress' => $oldProgress,
                        'new_progress' => $newProgress,
                        'title'        => 'Penambahan Task Baru',
                        'description'  => "Task '{$task->title}' ditambahkan. Progress otomatis terhitung menjadi {$newProgress}%",
                    ]);
                }
            }

            ActivityLogger::log('project_task.created', "Task '{$task->title}' ditambahkan pada proyek {$project->project_code}", $project);
        });

        return back()->with('success', 'Tugas baru berhasil ditambahkan pada proyek.');
    }

    /**
     * Update Task Status
     */
    public function updateTaskStatus(Request $request, ProjectTask $task)
    {
        abort_unless(
            $request->user()->can('update task status') || $request->user()->can('manage project tasks'),
            403
        );

        $request->validate(['status' => 'required|string']);

        $status = TaskStatus::from($request->status);

        DB::transaction(function () use ($task, $status) {
            $task->update([
                'status'       => $status,
                'progress'     => $status === TaskStatus::Done ? 100.00 : ($status === TaskStatus::InProgress ? 50.00 : 0.00),
                'completed_at' => $status === TaskStatus::Done ? now() : null,
            ]);

            $project = $task->project;

            if ($project->progress_mode === ProjectProgressMode::Automatic) {
                $oldProgress = (float) $project->progress;
                $newProgress = $project->calculateProgressFromTasks();
                $project->update(['progress' => $newProgress]);

                ProjectUpdate::create([
                    'project_id'   => $project->id,
                    'user_id'      => Auth::id(),
                    'update_type'  => ProjectUpdateType::Progress,
                    'old_status'   => $project->status->value,
                    'new_status'   => $project->status->value,
                    'old_progress' => $oldProgress,
                    'new_progress' => $newProgress,
                    'title'        => 'Update Status Task',
                    'description'  => "Task '{$task->title}' diubah ke '{$status->label()}'. Progress terhitung: {$newProgress}%",
                ]);
            }
        });

        return back()->with('success', 'Status tugas berhasil diperbarui.');
    }

    /**
     * Override Project Progress Manually
     */
    public function overrideProgress(Request $request, Project $project)
    {
        abort_unless($request->user()->can('override project progress'), 403);

        $request->validate([
            'progress' => 'required|numeric|min:0|max:100',
            'reason'   => 'required|string|min:5',
        ]);

        DB::transaction(function () use ($request, $project) {
            $oldProgress = (float) $project->progress;
            $newProgress = round((float) $request->progress, 2);

            $project->update([
                'progress'                 => $newProgress,
                'progress_mode'            => ProjectProgressMode::ManualOverride,
                'progress_override_reason' => $request->reason,
            ]);

            ProjectUpdate::create([
                'project_id'   => $project->id,
                'user_id'      => Auth::id(),
                'update_type'  => ProjectUpdateType::Override,
                'old_status'   => $project->status->value,
                'new_status'   => $project->status->value,
                'old_progress' => $oldProgress,
                'new_progress' => $newProgress,
                'title'        => 'Manual Override Progress',
                'description'  => "Progress di-override secara manual menjadi {$newProgress}%. Alasan: {$request->reason}",
            ]);

            ActivityLogger::log('project.progress_overridden', "Progress proyek {$project->project_code} di-override ke {$newProgress}%", $project);
        });

        return back()->with('success', 'Progress proyek berhasil di-override.');
    }

    /**
     * Upload document attached to project
     */
    public function uploadDocument(Request $request, Project $project)
    {
        abort_unless($request->user()->can('upload documents'), 403);

        $request->validate([
            'document_file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,zip,jpg,jpeg,png,webp|max:10240',
            'description'   => 'nullable|string|max:500',
        ]);

        $file = $request->file('document_file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $storedPath = \App\Support\AsterMedia::save($file, 'documents/projects', Str::uuid()->toString() . '.' . $ext);

        $doc = Document::create([
            'attachable_type' => 'project',
            'attachable_id'   => $project->id,
            'uploaded_by'     => Auth::id(),
            'disk'            => 'public',
            'path'            => $storedPath,
            'original_name'   => $file->getClientOriginalName(),
            'mime_type'       => $file->getMimeType() ?? 'application/octet-stream',
            'size'            => $file->getSize() ?: 0,
            'document_type'   => 'specification',
            'visibility'      => 'private',
            'description'     => $request->input('description'),
        ]);

        ActivityLogger::log('project_document.uploaded', "Dokumen '{$doc->original_name}' diunggah ke proyek {$project->project_code}", $project);

        return back()->with('success', 'Dokumen proyek berhasil diunggah.');
    }
}
