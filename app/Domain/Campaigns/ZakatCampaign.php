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
        parent::__construct($title, $targetAmount, 0.0);
    }

    /** Demonstrates polymorphism through an overridden abstract method. */
    public function getCampaignType(): string
    {
        return 'zakat';
    }
}
