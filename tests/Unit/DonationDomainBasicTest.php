<?php

namespace Tests\Unit;

use App\Domain\Campaigns\DonationCampaign;
use App\Domain\Campaigns\SocialCampaign;
use App\Domain\Campaigns\ZakatCampaign;
use App\Domain\Disbursements\DisbursementOrder;
use App\Domain\Donations\DonationTransaction;
use PHPUnit\Framework\TestCase;

class DonationDomainBasicTest extends TestCase
{
    /**
     * Verifies object composition and private campaign state behavior.
     *
     * Demonstrates instantiation, inheritance, composition, and encapsulation.
     */
    public function test_completed_transaction_updates_campaign_without_exposing_collected_amount(): void
    {
        $zakatCampaign = new ZakatCampaign('Zakat Pendidikan', 1000.0);
        $socialCampaign = new SocialCampaign('Bantuan Banjir', 1000.0);
        $transaction = new DonationTransaction($socialCampaign, 'Rainal Hanafi', 250.0);
        $disbursementOrder = new DisbursementOrder($socialCampaign, 'Relawan Banjir', 100.0);

        $transaction->complete();
        $disbursementOrder->execute();

        $this->assertInstanceOf(DonationCampaign::class, $zakatCampaign);
        $this->assertSame('zakat', $zakatCampaign->getCampaignType());
        $this->assertSame('completed', $transaction->getStatus());
        $this->assertSame(250.0, $socialCampaign->getCollectedAmount());
        $this->assertSame(100.0, $socialCampaign->getDisbursedAmount());
        $this->assertSame(25.0, $socialCampaign->getProgressPercentage());
        $this->assertSame(150.0, $socialCampaign->getRemainingBalance());
        $this->assertSame('completed', $disbursementOrder->getStatus());

        $property = new \ReflectionProperty(DonationCampaign::class, 'collectedAmount');

        $this->assertTrue($property->isPrivate());
    }

    /**
     * Verifies the campaign base is abstract and concrete campaigns implement its contracts differently.
     *
     * Demonstrates abstraction, inheritance, and polymorphism through observable behavior.
     */
    public function test_concrete_campaigns_provide_different_fees_and_recipient_categories(): void
    {
        $zakatCampaign = new ZakatCampaign('Zakat Pendidikan', 1000.0);
        $socialCampaign = new SocialCampaign('Bantuan Banjir', 1000.0);
        $campaignReflection = new \ReflectionClass(DonationCampaign::class);

        $this->assertTrue($campaignReflection->isAbstract());
        $this->assertSame(125.0, $zakatCampaign->calculateOperationalFee(1000.0));
        $this->assertSame(875.0, $zakatCampaign->calculateNetDonation(1000.0));
        $this->assertSame(50.0, $socialCampaign->calculateOperationalFee(1000.0));
        $this->assertSame(950.0, $socialCampaign->calculateNetDonation(1000.0));
        $this->assertSame([
            'fakir',
            'miskin',
            'amil',
            'mualaf',
            'riqab',
            'gharim',
            'fisabilillah',
            'ibnu_sabil',
        ], $zakatCampaign->getAllowedRecipientCategories());
        $this->assertSame([
            'bencana_alam',
            'kesehatan',
            'pendidikan',
            'panti_asuhan',
            'infrastruktur_umum',
        ], $socialCampaign->getAllowedRecipientCategories());
    }
}
