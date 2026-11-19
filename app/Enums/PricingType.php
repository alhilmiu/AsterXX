<?php

namespace App\Enums;

enum PricingType: string
{
    case Fixed = 'fixed';
    case From = 'from';
    case Custom = 'custom';

    public function label(): string
    {
        return match($this) {
            self::Fixed => 'Harga Tetap',
            self::From => 'Mulai Dari',
            self::Custom => 'Harga Khusus',
        };
    }
}
