<?php

namespace App\Services;

use App\Domain\Campaigns\DonationCampaign;
use App\Domain\Disbursements\DisbursementOrder;
use App\Interfaces\DisbursementInterface;

/**
 * Domain handler for campaign fund disbursements.
 *
 * Demonstrates Interface PBO by implementing the approved disbursement contract
 * and keeping validation/execution logic outside controllers.
 */
class DisbursementService implements DisbursementInterface
{
    /**
     * Validates order state, recipient category, and available campaign balance.
     *
     * Demonstrates programming against the interface contract.
     */
    public function validateDisbursement(DonationCampaign $campaign, DisbursementOrder $order): bool
    {
        return $order->getStatus() === 'pending'
            && in_array($order->getRecipientCategory(), $campaign->getAllowedRecipientCategories(), true)
            && $order->getAmount() <= $campaign->getRemainingBalance();
    }

    /**
     * Executes a valid order and returns a result summary.
     *
     * Demonstrates the interface's concrete behavior and controlled domain mutation.
     *
     * @return array{status: string, recipient: string, amount: float}
     *
     * @throws \InvalidArgumentException When the order violates campaign rules.
     */
    public function executeDisbursement(DonationCampaign $campaign, DisbursementOrder $order): array
    {
        if (! $this->validateDisbursement($campaign, $order)) {
            throw new \InvalidArgumentException('Disbursement order is invalid for this campaign.');
        }

        $order->execute();

        return [
            'status' => $order->getStatus(),
            'recipient' => $order->getRecipientName(),
            'amount' => $order->getAmount(),
        ];
    }
}
