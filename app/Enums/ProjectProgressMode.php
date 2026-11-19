<?php

namespace App\Enums;

enum ProjectProgressMode: string
{
    case Automatic = 'automatic';
    case ManualOverride = 'manual_override';

    public function label(): string
    {
        return match($this) {
            self::Automatic => 'Otomatis (dari Tasks)',
            self::ManualOverride => 'Override Manual',
        };
    }
}
