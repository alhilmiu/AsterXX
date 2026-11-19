<?php

namespace App\Enums;

enum BannerStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Active = 'active';

    public function label(): string
    {
        return match($this) {
            self::Draft => 'Draft',
            self::Published => 'Dipublikasikan',
            self::Active => 'Aktif',
        };
    }
}
