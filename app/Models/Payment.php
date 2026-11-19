<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Enums\PaymentStatus;
use App\Enums\PaymentMethod;

class Payment extends Model
{
    use HasFactory;

    // No soft delete for financial transactions
    protected $fillable = [
        'invoice_id',
        'amount',
        'payment_date',
        'method',
        'external_reference',
        'proof_media_id',
        'status',
        'notes',
        'recorded_by',
        'verified_by',
        'verified_at',
        'reversed_at',
        'reversal_reason',
    ];

    protected $casts = [
        'status' => PaymentStatus::class,
        'method' => PaymentMethod::class,
        'amount' => 'decimal:2',
        'payment_date' => 'date',
        'verified_at' => 'datetime',
        'reversed_at' => 'datetime',
    ];

    public function getPaymentMethodAttribute(): PaymentMethod
    {
        if ($this->method instanceof PaymentMethod) {
            return $this->method;
        }
        return PaymentMethod::tryFrom((string) $this->method) ?? PaymentMethod::BankTransfer;
    }

    public function getReferenceNumberAttribute(): ?string
    {
        return $this->external_reference;
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function proofMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'proof_media_id');
    }
}
