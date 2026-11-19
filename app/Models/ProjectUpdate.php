<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\ProjectUpdateType;

class ProjectUpdate extends Model
{
    use HasFactory;

    // Append-only — no updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'project_id',
        'user_id',
        'update_type',
        'old_status',
        'new_status',
        'old_progress',
        'new_progress',
        'title',
        'description',
    ];

    protected $casts = [
        'update_type' => ProjectUpdateType::class,
        'old_progress' => 'decimal:2',
        'new_progress' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function getTypeAttribute()
    {
        return $this->update_type;
    }

    public function getContentAttribute(): ?string
    {
        return $this->description ?? $this->title;
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
