<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Enums\QuotationStatus;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'quotation_number',
        'client_id',
        'created_by',
        'status',
        'issue_date',
        'valid_until',
        'subtotal',
        'discount_type',
        'discount_value',
        'discount_amount',
        'tax_enabled',
        'tax_rate',
        'tax_amount',
        'total',
        'currency',
        'notes',
        'terms',
        'accepted_at',
        'rejected_at',
        'sent_at',
    ];

    protected $casts = [
        'status' => QuotationStatus::class,
        'issue_date' => 'date',
        'valid_until' => 'date',
        'subtotal' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_enabled' => 'boolean',
        'tax_rate' => 'decimal:4',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'sent_at' => 'datetime',
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    /**
     * Computed subject label from quotation items or notes (since quotations table does not have a subject column per ERD/Database Dictionary).
     */
    public function getSubjectAttribute(): string
    {
        if ($this->relationLoaded('items') && $this->items->isNotEmpty()) {
            $first = $this->items->first()->item_name_snapshot;
            $count = $this->items->count();
            return $count > 1 ? "{$first} (+".($count - 1)." item)" : (string) $first;
        }

        $firstItem = $this->items()->value('item_name_snapshot');
        if ($firstItem) {
            return (string) $firstItem;
        }

        if (!empty($this->notes)) {
            $firstLine = trim( strtok($this->notes, "\r\n") );
            if ($firstLine !== '') {
                return \Illuminate\Support\Str::limit($firstLine, 80);
            }
        }

        return 'Penawaran ' . ($this->quotation_number ?? '');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class)->orderBy('sort_order');
    }

    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }
}
