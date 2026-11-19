<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Enums\InvoiceStatus;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'client_id',
        'order_id',
        'created_by',
        'status',
        'issue_date',
        'due_date',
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
        'issued_at',
        'cancelled_at',
    ];

    protected $casts = [
        'status' => InvoiceStatus::class,
        'issue_date' => 'date',
        'due_date' => 'date',
        'discount_value' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tax_enabled' => 'boolean',
        'tax_rate' => 'decimal:4',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'issued_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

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

        return 'Invoice ' . ($this->invoice_number ?? '');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('sort_order');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->orderByDesc('payment_date')->orderByDesc('id');
    }

    /**
     * Total amount paid calculated dynamically from verified payments only
     */
    public function getAmountPaidAttribute(): float
    {
        if (array_key_exists('verified_payments_sum', $this->attributes)) {
            return round((float) ($this->attributes['verified_payments_sum'] ?? 0), 2);
        }

        if ($this->relationLoaded('payments')) {
            return round((float) $this->payments
                ->filter(fn ($p) => ($p->status instanceof \BackedEnum ? $p->status->value : $p->status) === 'verified')
                ->sum('amount'), 2);
        }

        return round((float) $this->payments()
            ->where('status', 'verified')
            ->sum('amount'), 2);
    }

    /**
     * Amount due / outstanding = Total Invoice - Verified Payments
     */
    public function getAmountDueAttribute(): float
    {
        return round(max(0, (float) $this->total - $this->amount_paid), 2);
    }

    /**
     * Alias for amount_due (outstanding)
     */
    public function getOutstandingAttribute(): float
    {
        return $this->amount_due;
    }

    public function isOverdue(): bool
    {
        return $this->due_date !== null
            && $this->due_date->isPast()
            && $this->status !== InvoiceStatus::Paid
            && $this->status !== InvoiceStatus::Cancelled;
    }
}
