<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\Disbursement;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportingFeatureTest extends TestCase
{
    use RefreshDatabase;

    /** Verifies administrators can view filtered campaign reconciliation values. */
    public function test_admin_can_view_filtered_disbursement_report(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $campaign = Campaign::factory()->create([
            'title' => 'Report Campaign',
            'type' => 'zakat',
            'target_amount' => 1000000,
            'collected_amount' => 0,
            'disbursed_amount' => 0,
        ]);
        Donation::factory()->create([
            'campaign_id' => $campaign->id,
            'amount' => 500000,
            'operational_fee' => 62500,
            'created_at' => '2026-12-10',
        ]);
        Disbursement::factory()->create([
            'campaign_id' => $campaign->id,
            'amount' => 200000,
            'disbursed_at' => '2026-12-10',
        ]);

        $response = $this->actingAs($admin)->get(route('reports.index', [
            'type' => 'zakat',
            'date_from' => '2026-12-01',
            'date_to' => '2026-12-31',
        ]));

        $response->assertOk()
            ->assertSee('Report Campaign')
            ->assertSee('Rp 500.000')
            ->assertSee('Rp 62.500')
            ->assertSee('Rp 200.000')
            ->assertSee('50.0%');
    }

    /** Verifies donors cannot access the administrative report. */
    public function test_donor_cannot_view_disbursement_report(): void
    {
        $donor = User::factory()->create(['role' => 'donatur']);

        $response = $this->actingAs($donor)->get(route('reports.index'));

        $response->assertForbidden();
    }
}
