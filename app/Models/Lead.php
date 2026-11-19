<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Enums\LeadStatus;
use App\Enums\LeadSource;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_number',
        'name',
        'email',
        'phone',
        'company_name',
        'service_interest_id',
        'budget_min',
        'budget_max',
        'budget_label',
        'message',
        'source',
        'status',
        'assigned_to',
        'follow_up_at',
        'converted_at',
    ];

    protected $casts = [
        'status' => LeadStatus::class,
        'source' => LeadSource::class,
        'budget_min' => 'decimal:2',
        'budget_max' => 'decimal:2',
        'follow_up_at' => 'datetime',
        'converted_at' => 'datetime',
    ];

    public function getCompanyAttribute(): ?string
    {
        return $this->company_name;
    }

    public function getBudgetRangeAttribute(): ?string
    {
        return $this->budget_label;
    }

    public function serviceInterest(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_interest_id');
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(LeadActivity::class)->orderByDesc('created_at');
    }

    public function client(): HasOne
    {
        return $this->hasOne(Client::class, 'converted_from_lead_id');
    }
}
