<?php

namespace App\Services;

class CalculationService
{
    /**
     * Calculate subtotal, discount amount, tax amount, and total using DECIMAL-safe rounding
     */
    public static function calculate(float $subtotal, ?string $discountType, float $discountValue, float $taxRate = 0): array
    {
        $subtotal = round(max(0, $subtotal), 2);
        $discountValue = max(0, $discountValue);
        $taxRate = max(0, $taxRate);
        $discountAmount = 0.00;

        if (in_array($discountType, ['percentage', 'percent'], true)) {
            $discountValue = min(100, $discountValue);
            $discountAmount = round(($subtotal * $discountValue) / 100, 2);
        } elseif ($discountType === 'fixed') {
            $discountAmount = round(min($discountValue, $subtotal), 2);
        }

        $afterDiscount = round(max(0, $subtotal - $discountAmount), 2);
        $taxAmount = round(($afterDiscount * $taxRate) / 100, 2);
        $total = round($afterDiscount + $taxAmount, 2);

        return [
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'after_discount' => $afterDiscount,
            'tax_amount' => $taxAmount,
            'total' => $total,
        ];
    }
}
