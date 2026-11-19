<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\NumberDocumentType;

class NumberSequence extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_type',
        'period_key',
        'last_number',
    ];

    protected $casts = [
        'document_type' => NumberDocumentType::class,
        'last_number' => 'integer',
    ];
}
