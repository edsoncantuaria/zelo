<?php

namespace Database\Factories;

use App\Models\Competency;
use App\Models\Contract;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Competency>
 */
class CompetencyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $month = now()->startOfMonth();

        return [
            'contract_id' => Contract::factory(),
            'reference_month' => $month->toDateString(),
            'due_on' => $month->copy()->day(10)->toDateString(),
            'amount_cents' => 150000,
            'received_at' => null,
            'payment_method' => null,
        ];
    }
}
