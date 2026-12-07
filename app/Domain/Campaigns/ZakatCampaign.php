<?php

namespace App\Domain\Campaigns;

/**
 * Donation campaign specialized for zakat collection.
 *
 * Demonstrates inheritance and polymorphism while reusing the abstract parent.
 */
class ZakatCampaign extends DonationCampaign
{
    /** Demonstrates constructor delegation with a domain-specific fee default. */
    public function __construct(string $title, float $targetAmount)
    {
        parent::__construct($title, $targetAmount, 0.125);
    }

    /** Demonstrates polymorphism through an overridden abstract method. */
    public function getCampaignType(): string
    {
        return 'zakat';
    }

    /**
     * Calculates the twelve-and-a-half percent zakat operational deduction.
     *
     * Demonstrates polymorphism by implementing the abstract campaign calculation
     * with behavior specific to zakat funds.
     */
    public function calculateOperationalFee(float $amount): float
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Amount must be greater than zero.');
        }

        return round($amount * $this->operationalFeeRate, 2);
    }

    /**
     * Returns the eight Asnaf categories eligible for zakat distribution.
     *
     * Demonstrates polymorphism by returning recipient rules specific to zakat.
     */
    public function getAllowedRecipientCategories(): array
    {
        return [
            'fakir',
            'miskin',
            'amil',
            'mualaf',
            'riqab',
            'gharim',
            'fisabilillah',
            'ibnu_sabil',
        ];
    }
}
