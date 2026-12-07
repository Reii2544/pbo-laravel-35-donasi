<?php

namespace App\Support;

/**
 * Generates human-readable unique receipt codes.
 *
 * Demonstrates Static PBO by exposing stateless utility behavior through the class
 * without requiring an object instance.
 */
class ReceiptCodeGenerator
{
    /**
     * Generates a receipt code using prefix, current date, and a random suffix.
     *
     * Demonstrates a static method for a stateless reusable operation.
     */
    public static function generate(string $prefix = 'DON'): string
    {
        $normalizedPrefix = strtoupper(trim($prefix));

        if ($normalizedPrefix === '') {
            $normalizedPrefix = 'DON';
        }

        return sprintf('%s-%s-%s', $normalizedPrefix, date('Ymd'), strtoupper(bin2hex(random_bytes(2))));
    }
}
