<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Enums\ProjectStatus;
use App\Enums\ProjectProgressMode;
use App\Enums\TaskStatus;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_code',
        'order_id',
        'name',
        'description',
        'project_manager_id',
        'status',
        'progress',
        'progress_mode',
        'progress_override_reason',
        'start_date',
        'deadline',
        'completed_at',
    ];

    protected $casts = [
        'status' => ProjectStatus::class,
        'progress_mode' => ProjectProgressMode::class,
        'progress' => 'decimal:2',
        'start_date' => 'date',
        'deadline' => 'date',
        'completed_at' => 'datetime',
    ];

    public function getProjectNumberAttribute(): ?string
    {
        return $this->project_code;
    }

    public function getDueDateAttribute()
    {
        return $this->deadline;
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function projectManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'project_manager_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class)->orderBy('sort_order');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ProjectUpdate::class)->orderByDesc('created_at')->orderByDesc('id');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'attachable_id')
            ->where('attachable_type', 'project');
    }

    /**
     * Calculate progress automatically from tasks (weighted by weight column).
     */
    public function calculateProgressFromTasks(): float
    {
        $tasks = $this->tasks()->get();
        if ($tasks->isEmpty()) {
            return 0.00;
        }

        $totalWeight = (float) $tasks->sum('weight');
        if ($totalWeight <= 0) {
            return 0.00;
        }

        $completedWeight = (float) $tasks
            ->filter(fn ($t) => ($t->status instanceof TaskStatus ? $t->status : TaskStatus::tryFrom((string) $t->status)) === TaskStatus::Done)
            ->sum('weight');

        return round(($completedWeight / $totalWeight) * 100, 2);
    }
}
