<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    // Append-only — no updated_at
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getEventAttribute(): string
    {
        return $this->action ?? '';
    }

    public function getDescriptionAttribute(): string
    {
        if (is_array($this->new_values) && isset($this->new_values['_description'])) {
            return (string) $this->new_values['_description'];
        }

        return (string) ($this->action ?? '');
    }
}
