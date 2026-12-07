<?php

namespace App\Support;

use App\Domain\Campaigns\DonationCampaign;
use App\Domain\Campaigns\SocialCampaign;
use App\Domain\Campaigns\ZakatCampaign;
use App\Models\Campaign;

/** Converts persisted campaign models into their matching domain objects. */
class CampaignDomainFactory
{
    /**
     * Creates a concrete campaign domain object from its Eloquent representation.
     *
     * Demonstrates a factory boundary between persistence and domain layers.
     *
     * @throws \InvalidArgumentException When the stored campaign type is unsupported.
     */
    public static function fromModel(Campaign $campaign): DonationCampaign
    {
        $domainCampaign = match ($campaign->type) {
            'zakat' => new ZakatCampaign($campaign->title, (float) $campaign->target_amount),
            'social' => new SocialCampaign($campaign->title, (float) $campaign->target_amount),
            default => throw new \InvalidArgumentException("Unsupported campaign type: {$campaign->type}"),
        };

        if ((float) $campaign->collected_amount > 0) {
            $domainCampaign->addDonation((float) $campaign->collected_amount);
        }

        if ((float) $campaign->disbursed_amount > 0) {
            $domainCampaign->disburse((float) $campaign->disbursed_amount);
        }

        if ($campaign->status === 'closed') {
            $domainCampaign->close();
        }

        return $domainCampaign;
    }
}
