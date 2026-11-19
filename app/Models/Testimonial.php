<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\ContentStatus;

class Testimonial extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_display_name',
        'role',
        'company',
        'quote',
        'rating',
        'image_media_id',
        'status',
        'sort_order',
        'published_at',
    ];

    protected $casts = [
        'status' => ContentStatus::class,
        'rating' => 'integer',
        'sort_order' => 'integer',
        'published_at' => 'datetime',
    ];

    public function imageMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_media_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', ContentStatus::Published);
    }
}
