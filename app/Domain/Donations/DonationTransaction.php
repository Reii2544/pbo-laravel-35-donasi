<?php

namespace App\Domain\Donations;

use App\Domain\Campaigns\DonationCampaign;
use App\Traits\FormatsCurrency;

/**
 * Represents one donation transaction.
 *
 * Demonstrates object modeling, constructor validation, encapsulation, composition,
 * and a lightweight object lifecycle hook.
 */
class DonationTransaction
{
    use FormatsCurrency;

    /** @var DonationCampaign Campaign receiving this transaction. */
    private DonationCampaign $campaign;

    /** @var string Donor identity kept private behind a getter. */
    private string $donorName;

    /** @var float Transaction amount kept private behind a getter. */
    private float $amount;

    /** @var string Transaction lifecycle status. */
    private string $status = 'pending';

    /** Demonstrates a constructor establishing valid transaction invariants. */
    public function __construct(DonationCampaign $campaign, string $donorName, float $amount)
    {
        if (trim($donorName) === '') {
            throw new \InvalidArgumentException('Donor name cannot be empty.');
        }

        if ($amount <= 0) {
            throw new \InvalidArgumentException('Donation amount must be greater than zero.');
        }

        $this->campaign = $campaign;
        $this->donorName = trim($donorName);
        $this->amount = round($amount, 2);
    }

    /** Demonstrates encapsulation through a read-only accessor. */
    public function getDonorName(): string
    {
        return $this->donorName;
    }

    /** Demonstrates controlled access to a private amount property. */
    public function getAmount(): float
    {
        return $this->amount;
    }

    /** Demonstrates read access to private lifecycle state. */
    public function getStatus(): string
    {
        return $this->status;
    }

    /** Demonstrates composition and a controlled transaction state transition. */
    public function complete(): void
    {
        if ($this->status !== 'pending') {
            throw new \LogicException('Only pending donations can be completed.');
        }

        $this->campaign->addDonation($this->amount);
        $this->status = 'completed';
    }

    /** Demonstrates controlled mutation of private lifecycle state. */
    public function cancel(): void
    {
        if ($this->status !== 'pending') {
            throw new \LogicException('Only pending donations can be cancelled.');
        }

        $this->status = 'cancelled';
    }

    /** Demonstrates a lightweight destructor without external side effects. */
    public function __destruct()
    {
        unset($this->campaign);
    }
}
