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
        parent::__construct($title, $targetAmount, 5.0);
    }

    /** Demonstrates polymorphism through an overridden abstract method. */
    public function getCampaignType(): string
    {
        return 'social';
    }
}
