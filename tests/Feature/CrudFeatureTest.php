<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Models\Disbursement;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudFeatureTest extends TestCase
{
    use RefreshDatabase;

    /** Verifies administrators can create donors, campaigns, donations, and disbursements. */
    public function test_admin_can_use_the_main_crud_workflows(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $donor = User::factory()->create(['role' => 'donatur']);
        $category = CampaignCategory::factory()->create();

        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'New Donor',
            'email' => 'new-donor@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirectToRoute('users.index');

        $this->actingAs($admin)->post(route('campaigns.store'), [
            'campaign_category_id' => $category->id,
            'title' => 'School Aid',
            'slug' => 'school-aid',
            'type' => 'social',
            'description' => 'Support school supplies.',
            'target_amount' => 1000000,
            'status' => 'active',
        ])->assertRedirectToRoute('campaigns.index');

        $campaign = Campaign::where('slug', 'school-aid')->firstOrFail();

        $this->assertSame('admin', $admin->fresh()->role);

        $this->actingAs($admin)->post(route('donations.store'), [
            'user_id' => $donor->id,
            'campaign_id' => $campaign->id,
            'amount' => 500000,
            'payment_method' => 'qris',
        ])->assertRedirectToRoute('donations.index');

        $this->actingAs($admin)->post(route('disbursements.store'), [
            'campaign_id' => $campaign->id,
            'recipient_name' => 'School Foundation',
            'recipient_category' => 'pendidikan',
            'amount' => 100000,
            'disbursed_at' => '2026-12-07',
        ])->assertRedirectToRoute('disbursements.index');

        $this->assertDatabaseHas('users', ['email' => 'new-donor@example.com', 'role' => 'donatur']);
        $this->assertDatabaseHas('donations', ['campaign_id' => $campaign->id, 'user_id' => $donor->id]);
        $this->assertDatabaseHas('disbursements', ['campaign_id' => $campaign->id, 'recipient_name' => 'School Foundation']);
        $this->assertSame(500000.0, (float) $campaign->fresh()->collected_amount);
    }

    /** Verifies admin update/delete actions keep campaign financial totals synchronized. */
    public function test_admin_update_and_delete_reverse_financial_totals(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $campaign = Campaign::factory()->create(['collected_amount' => 500000, 'disbursed_amount' => 200000]);
        $donation = Donation::factory()->create(['campaign_id' => $campaign->id, 'amount' => 100000, 'status' => 'confirmed']);
        $disbursement = Disbursement::factory()->create(['campaign_id' => $campaign->id, 'amount' => 50000]);

        $this->actingAs($admin)->put(route('donations.update', $donation), ['status' => 'pending'])
            ->assertRedirectToRoute('donations.index');
        $this->actingAs($admin)->delete(route('donations.destroy', $donation))
            ->assertRedirectToRoute('donations.index');
        $this->actingAs($admin)->delete(route('disbursements.destroy', $disbursement))
            ->assertRedirectToRoute('disbursements.index');

        $this->assertDatabaseMissing('donations', ['id' => $donation->id]);
        $this->assertDatabaseMissing('disbursements', ['id' => $disbursement->id]);
        $this->assertSame(400000.0, (float) $campaign->fresh()->collected_amount);
        $this->assertSame(150000.0, (float) $campaign->fresh()->disbursed_amount);
    }

    /** Verifies donors can browse campaigns, create donations, and see only their own history. */
    public function test_donor_can_view_campaigns_and_create_own_donation(): void
    {
        $donor = User::factory()->create(['role' => 'donatur']);
        $otherDonor = User::factory()->create(['role' => 'donatur']);
        $campaign = Campaign::factory()->create(['status' => 'active']);
        Donation::factory()->create(['user_id' => $otherDonor->id, 'campaign_id' => $campaign->id]);

        $this->actingAs($donor)->get(route('campaigns.show', $campaign))->assertOk();
        $this->actingAs($donor)->post(route('donations.store'), [
            'campaign_id' => $campaign->id,
            'amount' => 250000,
            'payment_method' => 'transfer',
        ])->assertRedirectToRoute('donations.index');

        $response = $this->actingAs($donor)->get(route('donations.index'));

        $response->assertOk()->assertSee($donor->name)->assertDontSee($otherDonor->name);
        $this->assertDatabaseHas('donations', ['user_id' => $donor->id, 'campaign_id' => $campaign->id]);
    }

    /** Verifies closed campaigns return a friendly validation error without persisting a donation. */
    public function test_closed_campaign_error_is_returned_to_donor(): void
    {
        $donor = User::factory()->create(['role' => 'donatur']);
        $campaign = Campaign::factory()->create(['status' => 'closed']);

        $response = $this->actingAs($donor)->from(route('donations.create'))->post(route('donations.store'), [
            'campaign_id' => $campaign->id,
            'amount' => 100000,
            'payment_method' => 'transfer',
        ]);

        $response->assertRedirect(route('donations.create'))->assertSessionHasErrors('campaign_id');
        $this->assertDatabaseCount('donations', 0);
    }

    /** Verifies insufficient balance and invalid zakat recipient category errors. */
    public function test_disbursement_business_errors_are_returned_to_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = CampaignCategory::factory()->create();
        $socialCampaign = Campaign::factory()->create([
            'campaign_category_id' => $category->id,
            'type' => 'social',
            'collected_amount' => 100000,
            'disbursed_amount' => 0,
        ]);
        $zakatCampaign = Campaign::factory()->create([
            'campaign_category_id' => $category->id,
            'type' => 'zakat',
            'collected_amount' => 1000000,
            'disbursed_amount' => 0,
        ]);

        $insufficient = $this->actingAs($admin)->from(route('disbursements.create'))->post(route('disbursements.store'), [
            'campaign_id' => $socialCampaign->id,
            'recipient_name' => 'School Foundation',
            'recipient_category' => 'pendidikan',
            'amount' => 100001,
            'disbursed_at' => '2026-12-07',
        ]);

        $insufficient->assertRedirect(route('disbursements.create'))->assertSessionHasErrors('amount');

        $invalidCategory = $this->actingAs($admin)->from(route('disbursements.create'))->post(route('disbursements.store'), [
            'campaign_id' => $zakatCampaign->id,
            'recipient_name' => 'Public Clinic',
            'recipient_category' => 'kesehatan',
            'amount' => 100000,
            'disbursed_at' => '2026-12-07',
        ]);

        $invalidCategory->assertRedirect(route('disbursements.create'))->assertSessionHasErrors('amount');
        $this->assertDatabaseCount('disbursements', 0);
    }
}
