<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\BannerStatus;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'image_media_id',
        'cta_label',
        'cta_url',
        'status',
        'sort_order',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'status' => BannerStatus::class,
        'sort_order' => 'integer',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function imageMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_media_id');
    }

    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->where('status', BannerStatus::Active)
              ->orWhere('status', BannerStatus::Published);
        });
    }
}
