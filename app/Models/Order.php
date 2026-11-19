<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Enums\OrderStatus;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'quotation_id',
        'client_id',
        'created_by',
        'status',
        'order_date',
        'target_date',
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
        'confirmed_at',
        'completed_at',
        'cancelled_at',
    ];

    protected $casts = [
        'status' => OrderStatus::class,
        'order_date' => 'date',
        'target_date' => 'date',
        'subtotal' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_enabled' => 'boolean',
        'tax_rate' => 'decimal:4',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    /**
     * Computed subject label from order items or notes (since orders table does not have a subject column per ERD/Database Dictionary).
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

        return 'Order ' . ($this->order_number ?? '');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class)->orderBy('sort_order');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
