<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case BankTransfer = 'bank_transfer';
    case Cash = 'cash';
    case Cheque = 'cheque';
    case Qris = 'qris';
    case Other = 'other';

    public function label(): string
    {
        return match($this) {
            self::BankTransfer => 'Transfer Bank',
            self::Cash => 'Tunai',
            self::Cheque => 'Cek/Giro',
            self::Qris => 'QRIS',
            self::Other => 'Lainnya',
        };
    }
}
