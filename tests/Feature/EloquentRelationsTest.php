<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Models\Disbursement;
use App\Models\Donation;
use App\Models\User;
use App\Support\CampaignDomainFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EloquentRelationsTest extends TestCase
{
    use RefreshDatabase;

    /** Verifies all requested Eloquent relationships and domain conversion. */
    public function test_models_resolve_relationships_and_campaign_domain_factory(): void
    {
        $user = User::factory()->create();
        $category = CampaignCategory::factory()->create();
        $campaign = Campaign::factory()->for($category)->create([
            'type' => 'zakat',
            'target_amount' => 1000000,
        ]);
        $donation = Donation::factory()->for($user)->for($campaign)->create();
        $disbursement = Disbursement::factory()->for($campaign)->create([
            'recipient_category' => 'fakir',
        ]);

        $this->assertTrue($user->donations->contains($donation));
        $this->assertTrue($category->campaigns->contains($campaign));
        $this->assertTrue($campaign->campaignCategory->is($category));
        $this->assertTrue($campaign->donations->contains($donation));
        $this->assertTrue($campaign->disbursements->contains($disbursement));
        $this->assertTrue($donation->user->is($user));
        $this->assertTrue($donation->campaign->is($campaign));
        $this->assertTrue($disbursement->campaign->is($campaign));
        $this->assertSame('zakat', CampaignDomainFactory::fromModel($campaign)->getCampaignType());
    }
}
