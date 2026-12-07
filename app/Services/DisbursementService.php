<?php

namespace App\Services;

use App\Domain\Campaigns\DonationCampaign;
use App\Domain\Disbursements\DisbursementOrder;
use App\Exceptions\InsufficientCampaignFundsException;
use App\Exceptions\InvalidRecipientCategoryException;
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
            && $this->hasAllowedRecipientCategory($campaign, $order)
            && $this->hasSufficientFunds($campaign, $order);
    }

    /**
     * Executes a valid order and returns a result summary.
     *
     * Demonstrates the interface's concrete behavior and controlled domain mutation.
     *
     * @return array{status: string, recipient: string, amount: float}
     *
     * @throws InvalidRecipientCategoryException When the recipient category is invalid.
     * @throws InsufficientCampaignFundsException When the campaign balance is insufficient.
     */
    public function executeDisbursement(DonationCampaign $campaign, DisbursementOrder $order): array
    {
        $this->ensurePendingOrder($order);
        $this->ensureAllowedRecipientCategory($campaign, $order);
        $this->ensureSufficientFunds($campaign, $order);

        $order->execute();

        return [
            'status' => $order->getStatus(),
            'recipient' => $order->getRecipientName(),
            'amount' => $order->getAmount(),
        ];
    }

    /** Checks whether the order category is permitted by the campaign. */
    private function hasAllowedRecipientCategory(DonationCampaign $campaign, DisbursementOrder $order): bool
    {
        return in_array($order->getRecipientCategory(), $campaign->getAllowedRecipientCategories(), true);
    }

    /** Checks whether the order fits the campaign's remaining balance. */
    private function hasSufficientFunds(DonationCampaign $campaign, DisbursementOrder $order): bool
    {
        return $order->getAmount() <= $campaign->getRemainingBalance();
    }

    /** Ensures the order is still executable. */
    private function ensurePendingOrder(DisbursementOrder $order): void
    {
        if ($order->getStatus() !== 'pending') {
            throw new \LogicException('Only pending disbursement orders can be executed.');
        }
    }

    /**
     * Throws a typed exception when recipient classification is not allowed.
     *
     * @throws InvalidRecipientCategoryException When the category is not allowed.
     */
    private function ensureAllowedRecipientCategory(DonationCampaign $campaign, DisbursementOrder $order): void
    {
        $allowedCategories = $campaign->getAllowedRecipientCategories();

        if (! in_array($order->getRecipientCategory(), $allowedCategories, true)) {
            throw new InvalidRecipientCategoryException($order->getRecipientCategory(), $allowedCategories);
        }
    }

    /**
     * Throws a typed exception when campaign funds are insufficient.
     *
     * @throws InsufficientCampaignFundsException When balance is below the requested amount.
     */
    private function ensureSufficientFunds(DonationCampaign $campaign, DisbursementOrder $order): void
    {
        $availableAmount = $campaign->getRemainingBalance();

        if ($order->getAmount() > $availableAmount) {
            throw new InsufficientCampaignFundsException($order->getAmount(), $availableAmount);
        }
    }
}
