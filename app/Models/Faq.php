<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enums\ContentStatus;

class Faq extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'question',
        'answer',
        'category',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'status' => ContentStatus::class,
        'sort_order' => 'integer',
    ];

    public function scopePublished($query)
    {
        return $query->where('status', ContentStatus::Published);
    }
}
