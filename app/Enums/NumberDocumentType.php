<?php

namespace App\Enums;

enum NumberDocumentType: string
{
    case Lead = 'lead';
    case Quotation = 'quotation';
    case Order = 'order';
    case Project = 'project';
    case Invoice = 'invoice';
    case Expense = 'expense';

    public function prefix(): string
    {
        return match($this) {
            self::Lead => 'LED',
            self::Quotation => 'QUO',
            self::Order => 'ORD',
            self::Project => 'PRJ',
            self::Invoice => 'INV',
            self::Expense => 'EXP',
        };
    }

    public function label(): string
    {
        return match($this) {
            self::Lead => 'Lead',
            self::Quotation => 'Quotation',
            self::Order => 'Order',
            self::Project => 'Project',
            self::Invoice => 'Invoice',
            self::Expense => 'Expense',
        };
    }
}
