<?php

namespace App\Traits;

/**
 * Provides consistent Indonesian currency and percentage formatting.
 *
 * Demonstrates Trait PBO by packaging reusable behavior for unrelated domain
 * classes without forcing an inheritance relationship.
 */
trait FormatsCurrency
{
    /**
     * Formats a monetary amount as Indonesian Rupiah.
     *
     * Demonstrates reusable trait behavior shared by campaign and transaction objects.
     */
    public function formatRupiah(float $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    /**
     * Formats a percentage using Indonesian decimal notation.
     *
     * Demonstrates reusable presentation behavior without duplicating code in domains.
     */
    public function formatPercentage(float $percentage): string
    {
        return number_format($percentage, 1, ',', '.').'%';
    }
}
