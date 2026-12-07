<?php

namespace Tests\Unit;

use App\Domain\Campaigns\SocialCampaign;
use App\Domain\Disbursements\DisbursementOrder;
use App\Exceptions\CampaignClosedException;
use App\Exceptions\InsufficientCampaignFundsException;
use App\Exceptions\InvalidRecipientCategoryException;
use App\Services\DisbursementService;
use PHPUnit\Framework\TestCase;

class CustomDomainExceptionTest extends TestCase
{
    /** Verifies closed campaigns throw and expose the custom lifecycle exception. */
    public function test_closed_campaign_throws_campaign_closed_exception_that_can_be_caught(): void
    {
        $campaign = new SocialCampaign('Bantuan Banjir', 1000.0);
        $campaign->close();

        try {
            $campaign->addDonation(100.0);
            $this->fail('Expected CampaignClosedException was not thrown.');
        } catch (CampaignClosedException $exception) {
            $this->assertStringContainsString('Bantuan Banjir', $exception->getMessage());
        }
    }

    /** Verifies a disbursement above balance throws a custom funds exception. */
    public function test_overdrawn_disbursement_throws_insufficient_campaign_funds_exception(): void
    {
        $campaign = new SocialCampaign('Bantuan Kesehatan', 1000.0);
        $campaign->addDonation(100.0);
        $order = new DisbursementOrder($campaign, 'Klinik Sehat', 150.0, 'kesehatan');
        $service = new DisbursementService;

        try {
            $service->executeDisbursement($campaign, $order);
            $this->fail('Expected InsufficientCampaignFundsException was not thrown.');
        } catch (InsufficientCampaignFundsException $exception) {
            $this->assertStringContainsString('exceeds', $exception->getMessage());
        }
    }

    /** Verifies an invalid recipient category throws a custom category exception. */
    public function test_invalid_recipient_category_throws_custom_exception(): void
    {
        $campaign = new SocialCampaign('Bantuan Pendidikan', 1000.0);
        $campaign->addDonation(500.0);
        $order = new DisbursementOrder($campaign, 'Amil Zakat', 200.0, 'amil');
        $service = new DisbursementService;

        try {
            $service->executeDisbursement($campaign, $order);
            $this->fail('Expected InvalidRecipientCategoryException was not thrown.');
        } catch (InvalidRecipientCategoryException $exception) {
            $this->assertStringContainsString('amil', $exception->getMessage());
        }
    }
}
