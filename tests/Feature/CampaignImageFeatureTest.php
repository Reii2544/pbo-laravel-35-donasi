<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\CampaignCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CampaignImageFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_upload_replace_and_remove_campaign_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $category = CampaignCategory::factory()->create();
        $payload = [
            'campaign_category_id' => $category->id,
            'title' => 'Program pendidikan',
            'slug' => 'program-pendidikan',
            'type' => 'social',
            'description' => 'Dukungan alat belajar.',
            'target_amount' => 1000000,
            'status' => 'active',
        ];

        $this->actingAs($admin)->post(route('campaigns.store'), $payload + ['image' => $this->fakePng('school.png')])
            ->assertRedirectToRoute('campaigns.index');

        $campaign = Campaign::where('slug', $payload['slug'])->firstOrFail();
        $oldPath = $campaign->image_path;
        Storage::disk('public')->assertExists($oldPath);

        $this->put(route('campaigns.update', $campaign), $payload + ['image' => $this->fakePng('new-school.png')])
            ->assertRedirectToRoute('campaigns.show', $campaign);

        $newPath = $campaign->fresh()->image_path;
        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);

        $this->put(route('campaigns.update', $campaign), $payload + ['remove_image' => 1])
            ->assertRedirectToRoute('campaigns.show', $campaign);
        $this->assertNull($campaign->fresh()->image_path);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_campaign_listing_keeps_search_and_filter_and_renders_image(): void
    {
        Storage::fake('public');
        $donor = User::factory()->create(['role' => 'donatur']);
        $category = CampaignCategory::factory()->create();
        $imagePath = $this->fakePng('campaign.png')->store('campaigns', 'public');
        Campaign::factory()->create([
            'campaign_category_id' => $category->id,
            'title' => 'Bantu sekolah',
            'image_path' => $imagePath,
            'status' => 'active',
        ]);
        Campaign::factory()->create(['title' => 'Program lain']);

        $this->actingAs($donor)->get(route('campaigns.index', ['search' => 'sekolah', 'status' => 'active']))
            ->assertOk()
            ->assertSee('Bantu sekolah')
            ->assertDontSee('Program lain')
            ->assertSee(Storage::disk('public')->url($imagePath));
    }

    public function test_deleting_campaign_removes_its_stored_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $imagePath = $this->fakePng('campaign.png')->store('campaigns', 'public');
        $campaign = Campaign::factory()->create(['image_path' => $imagePath]);

        $this->actingAs($admin)->delete(route('campaigns.destroy', $campaign))
            ->assertRedirectToRoute('campaigns.index');

        Storage::disk('public')->assertMissing($imagePath);
        $this->assertDatabaseMissing('campaigns', ['id' => $campaign->id]);
    }

    public function test_navigation_shows_role_appropriate_routes_and_account_logout(): void
    {
        $donor = User::factory()->create(['role' => 'donatur']);
        $this->actingAs($donor)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Program Donasi')
            ->assertSee('Riwayat Donasi')
            ->assertSee('account-menu-toggle')
            ->assertSee(route('logout'))
            ->assertDontSee('Laporan');

        $campaign = Campaign::factory()->create();
        $this->actingAs($donor)->get(route('campaigns.index'))
            ->assertOk()
            ->assertDontSee(route('campaigns.edit', $campaign));

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Penyaluran')
            ->assertSee('Pengguna')
            ->assertSee('Laporan')
            ->assertSee('mobile-menu-toggle');
        $this->actingAs($admin)->get(route('campaigns.index'))
            ->assertOk()
            ->assertSee(route('campaigns.edit', $campaign));
        $this->actingAs($admin)->get(route('campaigns.show', $campaign))
            ->assertOk()
            ->assertSee(route('campaigns.edit', $campaign));
    }

    private function fakePng(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/Z1sAAAAASUVORK5CYII=')
        );
    }
}
