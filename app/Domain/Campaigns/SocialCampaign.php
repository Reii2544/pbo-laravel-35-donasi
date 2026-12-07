<?php

namespace App\Domain\Campaigns;

/**
 * Donation campaign specialized for social programs.
 *
 * Demonstrates inheritance and polymorphism while reusing common campaign behavior.
 */
class SocialCampaign extends DonationCampaign
{
    /** Demonstrates constructor delegation and a social-program fee default. */
    public function __construct(string $title, float $targetAmount)
    {
        parent::__construct($title, $targetAmount, 0.05);
    }

    /** Demonstrates polymorphism through an overridden abstract method. */
    public function getCampaignType(): string
    {
        return 'social';
    }

    /**
     * Calculates the five percent social-platform operational deduction.
     *
     * Demonstrates polymorphism by implementing the abstract campaign calculation
     * with behavior specific to social programs.
     */
    public function calculateOperationalFee(float $amount): float
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Amount must be greater than zero.');
        }

        return round($amount * $this->operationalFeeRate, 2);
    }

    /**
     * Returns the recipient categories allowed for general social programs.
     *
     * Demonstrates polymorphism by returning recipient rules specific to social aid.
     */
    public function getAllowedRecipientCategories(): array
    {
        return [
            'bencana_alam',
            'kesehatan',
            'pendidikan',
            'panti_asuhan',
            'infrastruktur_umum',
        ];
    }
}
