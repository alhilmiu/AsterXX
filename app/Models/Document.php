<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use App\Enums\DocumentType;
use App\Enums\DocumentVisibility;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'attachable_type',
        'attachable_id',
        'uploaded_by',
        'disk',
        'path',
        'original_name',
        'mime_type',
        'size',
        'document_type',
        'visibility',
        'description',
    ];

    protected $casts = [
        'document_type' => DocumentType::class,
        'visibility' => DocumentVisibility::class,
        'size' => 'integer',
    ];

    public function getNameAttribute(): ?string
    {
        return $this->original_name;
    }

    public function getFilePathAttribute(): ?string
    {
        return $this->path;
    }

    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
