<?php

namespace App\Enums;

enum InvoiceStatus: string
{
    case Draft = 'draft';
    case Sent = 'sent';
    case Issued = 'issued';
    case Partial = 'partial';
    case PartiallyPaid = 'partially_paid';
    case Paid = 'paid';
    case Overdue = 'overdue';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::Draft => 'Draft',
            self::Sent, self::Issued => 'Diterbitkan / Sent',
            self::Partial, self::PartiallyPaid => 'Dibayar Sebagian',
            self::Paid => 'Lunas (Paid)',
            self::Overdue => 'Jatuh Tempo (Overdue)',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Draft => 'gray',
            self::Sent, self::Issued => 'blue',
            self::Partial, self::PartiallyPaid => 'yellow',
            self::Paid => 'green',
            self::Overdue => 'red',
            self::Cancelled => 'slate',
        };
    }
}
