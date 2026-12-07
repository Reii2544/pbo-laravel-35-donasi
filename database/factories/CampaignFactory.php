<?php

namespace Database\Factories;

use App\Models\Campaign;
use App\Models\CampaignCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Campaign>
 */
class CampaignFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'campaign_category_id' => CampaignCategory::factory(),
            'title' => fake()->sentence(4),
            'slug' => fn (array $attributes): string => Str::slug($attributes['title']),
            'type' => fake()->randomElement(['zakat', 'social']),
            'description' => fake()->paragraph(),
            'target_amount' => fake()->randomFloat(2, 1000000, 10000000),
            'collected_amount' => 0,
            'disbursed_amount' => 0,
            'status' => 'active',
            'deadline' => fake()->optional()->dateTimeBetween('now', '+6 months'),
        ];
    }
}
