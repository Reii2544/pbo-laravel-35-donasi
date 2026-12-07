<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Disbursement;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardFeatureTest extends TestCase
{
    use RefreshDatabase;

    /** Verifies administrators receive aggregate dashboard cards, progress data, and recent donations. */
    public function test_admin_dashboard_shows_statistics_and_recent_activity(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->count(2)->create(['role' => 'donatur']);
        $campaign = Campaign::factory()->create([
            'target_amount' => 1000000,
            'collected_amount' => 600000,
            'disbursed_amount' => 150000,
            'status' => 'active',
        ]);
        Donation::factory()->create(['campaign_id' => $campaign->id, 'amount' => 600000]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Total Donatur')
            ->assertSee('Rp 600.000')
            ->assertSee('Rp 150.000')
            ->assertSee('60.0%')
            ->assertSee($campaign->title);
    }

    /** Verifies donors receive private totals and recent donations without admin-only statistics. */
    public function test_donor_dashboard_shows_personal_statistics(): void
    {
        $donor = User::factory()->create(['role' => 'donatur']);
        $campaign = Campaign::factory()->create(['status' => 'active']);
        Donation::factory()->create(['user_id' => $donor->id, 'campaign_id' => $campaign->id, 'amount' => 250000]);

        $response = $this->actingAs($donor)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Total donasi pribadi')
            ->assertSee('Rp 250.000')
            ->assertSee('Program yang pernah dibantu')
            ->assertDontSee('Total Donatur');
    }

    /** Verifies campaign search, type, status, and category filters compose correctly. */
    public function test_campaign_filters_return_matching_programs(): void
    {
        $donor = User::factory()->create(['role' => 'donatur']);
        $matching = Campaign::factory()->create(['title' => 'Zakat Pendidikan', 'type' => 'zakat', 'status' => 'active']);
        Campaign::factory()->create(['title' => 'Bantuan Sosial', 'type' => 'social', 'status' => 'closed']);

        $response = $this->actingAs($donor)->get(route('campaigns.index', [
            'search' => 'Zakat',
            'type' => 'zakat',
            'campaign_category_id' => $matching->campaign_category_id,
            'status' => 'active',
        ]));

        $response->assertOk()->assertSee($matching->title)->assertDontSee('Bantuan Sosial');
    }

    /** Verifies donation and disbursement lists filter by text and date range. */
    public function test_transaction_lists_filter_by_search_and_date_range(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $campaign = Campaign::factory()->create();
        $donation = Donation::factory()->create(['campaign_id' => $campaign->id, 'receipt_code' => 'DON-MATCH', 'created_at' => '2026-12-10']);
        Donation::factory()->create(['campaign_id' => $campaign->id, 'receipt_code' => 'DON-OLD', 'created_at' => '2026-11-10']);
        $disbursement = Disbursement::factory()->create(['campaign_id' => $campaign->id, 'disbursement_code' => 'DSP-MATCH', 'recipient_name' => 'Rumah Sehat', 'disbursed_at' => '2026-12-10']);
        Disbursement::factory()->create(['campaign_id' => $campaign->id, 'disbursement_code' => 'DSP-OLD', 'disbursed_at' => '2026-11-10']);

        $donations = $this->actingAs($admin)->get(route('donations.index', ['search' => $donation->receipt_code, 'date_from' => '2026-12-01', 'date_to' => '2026-12-31']));
        $disbursements = $this->actingAs($admin)->get(route('disbursements.index', ['search' => $disbursement->recipient_name, 'date_from' => '2026-12-01', 'date_to' => '2026-12-31']));

        $donations->assertOk()->assertSee('DON-MATCH')->assertDontSee('DON-OLD');
        $disbursements->assertOk()->assertSee('DSP-MATCH')->assertDontSee('DSP-OLD');
    }

    /** Verifies the transparency endpoint delegates fee calculation to the selected domain campaign. */
    public function test_transparency_endpoint_returns_zakat_allocation(): void
    {
        $donor = User::factory()->create(['role' => 'donatur']);

        $response = $this->actingAs($donor)->getJson(route('campaigns.transparency', ['type' => 'zakat', 'amount' => 100000]));

        $response->assertOk()->assertJson([
            'amount' => 100000,
            'operational_fee' => 12500,
            'net_amount' => 87500,
            'fee_percentage' => 12.5,
        ]);
    }
}
