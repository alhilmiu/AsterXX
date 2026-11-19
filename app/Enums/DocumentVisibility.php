<?php

namespace App\Enums;

enum DocumentVisibility: string
{
    case Private = 'private';
    case Internal = 'internal';

    public function label(): string
    {
        return match($this) {
            self::Private => 'Privat',
            self::Internal => 'Internal',
        };
    }
}
