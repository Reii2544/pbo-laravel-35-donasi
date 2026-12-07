<?php

namespace Database\Factories;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use App\Support\ReceiptCodeGenerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Donation>
 */
class DonationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'campaign_id' => Campaign::factory(),
            'receipt_code' => ReceiptCodeGenerator::generate(),
            'donor_name' => fake()->name(),
            'amount' => fake()->randomFloat(2, 100000, 5000000),
            'operational_fee' => 0,
            'net_amount' => fn (array $attributes): float => $attributes['amount'],
            'payment_method' => fake()->randomElement(['transfer', 'qris', 'virtual_account']),
            'status' => 'confirmed',
            'notes' => null,
        ];
    }
}
