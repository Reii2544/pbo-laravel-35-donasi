<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Signals an attempt to donate to a closed campaign.
 *
 * Demonstrates Custom Exception PBO by expressing campaign lifecycle violations
 * as a catchable domain-specific type.
 */
class CampaignClosedException extends RuntimeException
{
    /**
     * Creates a typed campaign-lifecycle failure.
     *
     * @param  string  $campaignTitle  Campaign that no longer accepts donations.
     */
    public function __construct(string $campaignTitle)
    {
        parent::__construct(sprintf('Campaign "%s" is closed and cannot receive donations.', $campaignTitle));
    }
}
