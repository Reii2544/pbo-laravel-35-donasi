<?php

namespace Database\Factories;

use App\Models\Campaign;
use App\Models\Disbursement;
use App\Support\ReceiptCodeGenerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Disbursement>
 */
class DisbursementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'campaign_id' => Campaign::factory(),
            'disbursement_code' => ReceiptCodeGenerator::generate('DSP'),
            'recipient_name' => fake()->company(),
            'recipient_category' => 'pendidikan',
            'amount' => fake()->randomFloat(2, 100000, 1000000),
            'disbursed_at' => fake()->date(),
            'notes' => null,
        ];
    }
}
