<?php

namespace App\Enums;

enum SiteSettingType: string
{
    case Text = 'text';
    case Json = 'json';
    case Boolean = 'boolean';
    case Image = 'image';

    public function label(): string
    {
        return match($this) {
            self::Text => 'Teks',
            self::Json => 'JSON',
            self::Boolean => 'Boolean',
            self::Image => 'Gambar',
        };
    }
}
