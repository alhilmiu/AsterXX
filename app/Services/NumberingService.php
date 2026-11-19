<?php

namespace App\Services;

use App\Enums\NumberDocumentType;
use App\Models\NumberSequence;
use Illuminate\Support\Facades\DB;

class NumberingService
{
    /**
     * Generate document number in format: PREFIX-YYYYMM-XXXX
     * e.g. EXP-202611-0001
     * Uses row-level locking (lockForUpdate) inside a database transaction to prevent race conditions.
     */
    public static function generate(NumberDocumentType $type): string
    {
        return DB::transaction(function () use ($type) {
            $periodKey = now()->format('Ym');

            $sequence = NumberSequence::where('document_type', $type->value)
                ->where('period_key', $periodKey)
                ->lockForUpdate()
                ->first();

            if (!$sequence) {
                $sequence = NumberSequence::create([
                    'document_type' => $type->value,
                    'period_key' => $periodKey,
                    'last_number' => 1,
                ]);
                $nextNumber = 1;
            } else {
                $sequence->increment('last_number');
                $nextNumber = $sequence->last_number;
            }

            return sprintf('%s-%s-%04d', $type->prefix(), $periodKey, $nextNumber);
        });
    }
}
