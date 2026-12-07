<?php

namespace App\Interfaces;

use App\Domain\Campaigns\DonationCampaign;
use App\Domain\Disbursements\DisbursementOrder;

/**
 * Contract for validating and executing campaign fund disbursements.
 *
 * Demonstrates Interface PBO: consumers depend on this contract while concrete
 * handlers remain replaceable without changing the calling code.
 */
interface DisbursementInterface
{
    /** Demonstrates a required behavior shared by all implementations. */
    public function validateDisbursement(DonationCampaign $campaign, DisbursementOrder $order): bool;

    /**
     * Demonstrates a stable result contract across interchangeable implementations.
     *
     * @return array{status: string, recipient: string, amount: float}
     */
    public function executeDisbursement(DonationCampaign $campaign, DisbursementOrder $order): array;
}
