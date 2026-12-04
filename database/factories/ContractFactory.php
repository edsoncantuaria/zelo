<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contract>
 */
class ContractFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'tenant_name' => fake()->name(),
            'tenant_document' => null,
            'monthly_rent_cents' => fake()->randomElement([120000, 150000, 180000, 250000]),
            'due_day' => fake()->numberBetween(1, 28),
            'starts_on' => now()->startOfYear()->toDateString(),
            'ends_on' => null,
            'adjustment_note' => 'Reajuste anual; o usuário informa o novo valor.',
        ];
    }
}
