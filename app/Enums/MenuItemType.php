<?php

namespace App\Enums;

enum MenuItemType: string
{
    case Url = 'url';
    case Page = 'page';

    public function label(): string
    {
        return match($this) {
            self::Url => 'URL Kustom',
            self::Page => 'Halaman',
        };
    }
}
