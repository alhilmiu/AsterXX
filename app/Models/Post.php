<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Enums\ContentStatus;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'author_id',
        'featured_media_id',
        'title',
        'slug',
        'excerpt',
        'body',
        'status',
        'published_at',
        'seo_title',
        'seo_description',
        'canonical_url',
    ];

    protected $casts = [
        'status' => ContentStatus::class,
        'published_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function featuredMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'featured_media_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(BlogTag::class, 'post_tags', 'post_id', 'blog_tag_id');
    }

    public function getContentAttribute(): ?string
    {
        return $this->body;
    }

    public function getMetaTitleAttribute(): ?string
    {
        return $this->seo_title;
    }

    public function getMetaDescriptionAttribute(): ?string
    {
        return $this->seo_description;
    }

    public function scopePublished($query)
    {
        return $query->where('status', ContentStatus::Published);
    }
}
