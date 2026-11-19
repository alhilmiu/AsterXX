<?php

namespace App\Enums;

enum LeadSource: string
{
    case Website = 'website';
    case Referral = 'referral';
    case Social = 'social';
    case Manual = 'manual';
    case Other = 'other';

    public function label(): string
    {
        return match($this) {
            self::Website => 'Website',
            self::Referral => 'Referral',
            self::Social => 'Media Sosial',
            self::Manual => 'Input Manual',
            self::Other => 'Lainnya',
        };
    }
}
