<?php

namespace App\Domain\Disbursements;

use App\Domain\Campaigns\DonationCampaign;

/**
 * Represents an order to disburse campaign funds to a recipient.
 *
 * Demonstrates composition, encapsulation, constructor validation, and controlled
 * state transitions around sensitive disbursement data.
 */
class DisbursementOrder
{
    /** @var DonationCampaign Campaign funding the order. */
    private DonationCampaign $campaign;

    /** @var string Recipient name kept private behind a getter. */
    private string $recipientName;

    /** @var float Disbursement amount kept private behind a getter. */
    private float $amount;

    /** @var string Order lifecycle status. */
    private string $status = 'pending';

    /** Demonstrates constructor validation and encapsulated initialization. */
    public function __construct(DonationCampaign $campaign, string $recipientName, float $amount)
    {
        if (trim($recipientName) === '') {
            throw new \InvalidArgumentException('Recipient name cannot be empty.');
        }

        if ($amount <= 0) {
            throw new \InvalidArgumentException('Disbursement amount must be greater than zero.');
        }

        $this->campaign = $campaign;
        $this->recipientName = trim($recipientName);
        $this->amount = round($amount, 2);
    }

    /** Demonstrates encapsulation of recipient state. */
    public function getRecipientName(): string
    {
        return $this->recipientName;
    }

    /** Demonstrates controlled access to private financial state. */
    public function getAmount(): float
    {
        return $this->amount;
    }

    /** Demonstrates a read-only boundary for lifecycle state. */
    public function getStatus(): string
    {
        return $this->status;
    }

    /** Demonstrates composition and a controlled mutator preserving balance rules. */
    public function execute(): void
    {
        if ($this->status !== 'pending') {
            throw new \LogicException('Only pending disbursement orders can be executed.');
        }

        $this->campaign->disburse($this->amount);
        $this->status = 'completed';
    }

    /** Demonstrates controlled mutation of private lifecycle state. */
    public function cancel(): void
    {
        if ($this->status !== 'pending') {
            throw new \LogicException('Only pending disbursement orders can be cancelled.');
        }

        $this->status = 'cancelled';
    }
}
