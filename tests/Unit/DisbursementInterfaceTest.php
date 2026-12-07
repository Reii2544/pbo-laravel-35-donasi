<?php

namespace Tests\Unit;

use App\Domain\Campaigns\SocialCampaign;
use App\Domain\Disbursements\DisbursementOrder;
use App\Exceptions\InvalidRecipientCategoryException;
use App\Interfaces\DisbursementInterface;
use App\Services\DisbursementService;
use PHPUnit\Framework\TestCase;

class DisbursementInterfaceTest extends TestCase
{
    /**
     * Verifies the service implements the contract and executes a valid order.
     *
     * Demonstrates interface conformance and contract-based behavior.
     */
    public function test_service_implements_contract_and_executes_valid_order(): void
    {
        $campaign = new SocialCampaign('Bantuan Pendidikan', 1000.0);
        $campaign->addDonation(500.0);
        $order = new DisbursementOrder($campaign, 'Sekolah Harapan', 200.0, 'pendidikan');
        $service = new DisbursementService;

        $this->assertInstanceOf(DisbursementInterface::class, $service);
        $this->assertTrue($service->validateDisbursement($campaign, $order));

        $result = $service->executeDisbursement($campaign, $order);

        $this->assertSame([
            'status' => 'completed',
            'recipient' => 'Sekolah Harapan',
            'amount' => 200.0,
        ], $result);
        $this->assertSame(200.0, $campaign->getDisbursedAmount());
    }

    /** Demonstrates rejection when a category is outside the campaign contract. */
    public function test_service_rejects_disbursement_with_unauthorized_category(): void
    {
        $campaign = new SocialCampaign('Bantuan Pendidikan', 1000.0);
        $campaign->addDonation(500.0);
        $order = new DisbursementOrder($campaign, 'Amil Zakat', 200.0, 'amil');
        $service = new DisbursementService;

        $this->assertFalse($service->validateDisbursement($campaign, $order));
        $this->expectException(InvalidRecipientCategoryException::class);

        $service->executeDisbursement($campaign, $order);
    }
}
