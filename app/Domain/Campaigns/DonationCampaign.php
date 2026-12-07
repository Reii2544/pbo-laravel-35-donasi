<?php

namespace App\Domain\Campaigns;

use App\Exceptions\CampaignClosedException;
use App\Exceptions\InsufficientCampaignFundsException;
use App\Traits\FormatsCurrency;

/**
 * Base domain object for donation campaigns.
 *
 * Demonstrates class/object design, abstraction, inheritance, encapsulation,
 * properties, methods, and controlled state mutation.
 */
abstract class DonationCampaign
{
    use FormatsCurrency;

    /** @var string Protected campaign identity inherited by concrete campaigns. */
    protected string $title;

    /** @var float Protected fundraising target inherited by concrete campaigns. */
    protected float $targetAmount;

    /** @var float Protected operational fee rate as a decimal inherited by concrete campaigns. */
    protected float $operationalFeeRate;

    /** @var float Private collected funds, changed only through domain methods. */
    private float $collectedAmount = 0.0;

    /** @var float Private disbursed funds, changed only through domain methods. */
    private float $disbursedAmount = 0.0;

    /** @var string Private lifecycle status exposed through a getter. */
    private string $status = 'open';

    /**
     * Initializes common campaign state and validates its invariants.
     *
     * Demonstrates a constructor enforcing encapsulation at object creation.
     *
     * @throws \InvalidArgumentException When an input violates domain rules.
     */
    public function __construct(string $title, float $targetAmount, float $operationalFeeRate)
    {
        if (trim($title) === '') {
            throw new \InvalidArgumentException('Campaign title cannot be empty.');
        }

        if ($targetAmount <= 0) {
            throw new \InvalidArgumentException('Campaign target amount must be greater than zero.');
        }

        if ($operationalFeeRate < 0 || $operationalFeeRate > 1) {
            throw new \InvalidArgumentException('Operational fee rate must be between zero and one.');
        }

        $this->title = trim($title);
        $this->targetAmount = round($targetAmount, 2);
        $this->operationalFeeRate = $operationalFeeRate;
    }

    /** Demonstrates encapsulation through controlled title access. */
    public function getTitle(): string
    {
        return $this->title;
    }

    /** Demonstrates a getter for the protected target property. */
    public function getTargetAmount(): float
    {
        return $this->targetAmount;
    }

    /** Demonstrates strict encapsulation of collected financial state. */
    public function getCollectedAmount(): float
    {
        return $this->collectedAmount;
    }

    /** Demonstrates strict encapsulation of disbursed financial state. */
    public function getDisbursedAmount(): float
    {
        return $this->disbursedAmount;
    }

    /** Demonstrates controlled access to the inherited operational fee rate. */
    public function getOperationalFeeRate(): float
    {
        return $this->operationalFeeRate;
    }

    /** Demonstrates read access to private lifecycle state. */
    public function getStatus(): string
    {
        return $this->status;
    }

    /** Encapsulates calculation of funds remaining for disbursement. */
    public function getRemainingBalance(): float
    {
        return round($this->collectedAmount - $this->disbursedAmount, 2);
    }

    /**
     * Encapsulates the canonical campaign progress calculation.
     *
     * Demonstrates Final PBO: child classes cannot override this shared formula,
     * preserving consistent progress semantics for every campaign type.
     */
    final public function getProgressPercentage(): float
    {
        return round(min(($this->collectedAmount / $this->targetAmount) * 100, 100), 2);
    }

    /**
     * Adds a validated donation through a controlled mutator.
     *
     * @throws \InvalidArgumentException When the amount is not positive.
     * @throws CampaignClosedException When the campaign is closed.
     */
    public function addDonation(float $amount): void
    {
        $this->ensurePositiveAmount($amount);

        if ($this->status !== 'open') {
            throw new CampaignClosedException($this->title);
        }

        $this->collectedAmount = round($this->collectedAmount + $amount, 2);
    }

    /** Demonstrates a state transition through a domain method. */
    public function close(): void
    {
        $this->status = 'closed';
    }

    /**
     * Records a disbursement while protecting the available balance.
     *
     * @throws \InvalidArgumentException When the amount is not positive.
     * @throws InsufficientCampaignFundsException When the amount exceeds the remaining balance.
     */
    public function disburse(float $amount): void
    {
        $this->ensurePositiveAmount($amount);

        if ($amount > $this->getRemainingBalance()) {
            throw new InsufficientCampaignFundsException($amount, $this->getRemainingBalance());
        }

        $this->disbursedAmount = round($this->disbursedAmount + $amount, 2);
    }

    /**
     * Calculates the campaign-specific operational deduction.
     *
     * Demonstrates abstraction: the base class defines the required contract,
     * while each concrete campaign supplies its own implementation.
     */
    abstract public function calculateOperationalFee(float $amount): float;

    /**
     * Returns recipient categories allowed by this campaign type.
     *
     * Demonstrates abstraction and polymorphism through a subclass-specific contract.
     */
    abstract public function getAllowedRecipientCategories(): array;

    /**
     * Calculates the donation amount after the campaign-specific deduction.
     *
     * Demonstrates polymorphism because the invoked abstract method resolves to the
     * concrete implementation of the current campaign object.
     *
     * @throws \InvalidArgumentException When the amount is not positive.
     */
    public function calculateNetDonation(float $amount): float
    {
        $this->ensurePositiveAmount($amount);

        return round($amount - $this->calculateOperationalFee($amount), 2);
    }

    /** Demonstrates abstraction and polymorphism through the campaign classification contract. */
    abstract public function getCampaignType(): string;

    /** Keeps amount invariants inside the class boundary. */
    private function ensurePositiveAmount(float $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Amount must be greater than zero.');
        }
    }
}
