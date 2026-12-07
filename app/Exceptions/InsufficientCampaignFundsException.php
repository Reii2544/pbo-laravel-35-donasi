<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Signals an attempted disbursement above a campaign's available balance.
 *
 * Demonstrates Custom Exception PBO by giving a business rule its own typed
 * failure that callers can catch independently.
 */
class InsufficientCampaignFundsException extends RuntimeException
{
    /**
     * Creates a typed insufficient-funds failure with financial context.
     *
     * @param  float  $requestedAmount  Amount requested for disbursement.
     * @param  float  $availableAmount  Balance currently available.
     */
    public function __construct(float $requestedAmount, float $availableAmount)
    {
        parent::__construct(sprintf(
            'Disbursement of %.2f exceeds the available campaign balance of %.2f.',
            $requestedAmount,
            $availableAmount
        ));
    }
}
