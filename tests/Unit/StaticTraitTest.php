<?php

namespace Tests\Unit;

use App\Domain\Campaigns\DonationCampaign;
use App\Domain\Campaigns\SocialCampaign;
use App\Domain\Disbursements\DisbursementOrder;
use App\Domain\Donations\DonationTransaction;
use App\Support\ReceiptCodeGenerator;
use PHPUnit\Framework\TestCase;

class StaticTraitTest extends TestCase
{
    /**
     * Verifies shared currency formatting is available on all requested domain objects.
     *
     * Demonstrates Trait PBO through reused behavior without inheritance coupling.
     */
    public function test_domain_objects_format_currency_and_percentage_consistently(): void
    {
        $campaign = new SocialCampaign('Bantuan Sosial', 1000.0);
        $transaction = new DonationTransaction($campaign, 'Rainal Hanafi', 150000.0);
        $order = new DisbursementOrder($campaign, 'Panti Asuhan', 75000.0, 'panti_asuhan');

        $this->assertSame('Rp 150.000', $campaign->formatRupiah(150000.0));
        $this->assertSame('75,5%', $campaign->formatPercentage(75.5));
        $this->assertSame('Rp 150.000', $transaction->formatRupiah(150000.0));
        $this->assertSame('Rp 75.000', $order->formatRupiah(75000.0));
    }

    /** Demonstrates Static PBO through deterministic receipt-code shape checks. */
    public function test_receipt_code_generator_returns_prefixed_dated_unique_code(): void
    {
        $receiptCode = ReceiptCodeGenerator::generate('penyaluran');

        $this->assertMatchesRegularExpression('/^PENYALURAN-'.date('Ymd').'-[A-F0-9]{4}$/', $receiptCode);
        $this->assertNotSame($receiptCode, ReceiptCodeGenerator::generate('penyaluran'));
    }

    /** Demonstrates Final PBO by verifying the canonical progress formula on a campaign. */
    public function test_campaign_progress_uses_final_shared_formula(): void
    {
        $campaign = new SocialCampaign('Pendidikan Anak', 2000.0);
        $campaign->addDonation(1500.0);

        $this->assertSame(75.0, $campaign->getProgressPercentage());
    }

    /** Verifies the progress formula is final and cannot be replaced by child classes. */
    public function test_progress_method_is_final(): void
    {
        $method = new \ReflectionMethod(DonationCampaign::class, 'getProgressPercentage');

        $this->assertTrue($method->isFinal());
    }

    /** Verifies empty receipt prefixes fall back to a safe default. */
    public function test_receipt_generator_uses_default_prefix_for_blank_input(): void
    {
        $this->assertMatchesRegularExpression('/^DON-'.date('Ymd').'-[A-F0-9]{4}$/', ReceiptCodeGenerator::generate('   '));
    }
}
