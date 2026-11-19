<?php

namespace App\Enums;

enum DocumentType: string
{
    case Contract = 'contract';
    case Proposal = 'proposal';
    case Invoice = 'invoice';
    case Receipt = 'receipt';
    case Other = 'other';

    public function label(): string
    {
        return match($this) {
            self::Contract => 'Kontrak',
            self::Proposal => 'Proposal',
            self::Invoice => 'Invoice',
            self::Receipt => 'Kwitansi',
            self::Other => 'Lainnya',
        };
    }
}
