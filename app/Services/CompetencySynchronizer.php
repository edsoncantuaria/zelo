<?php

namespace App\Services;

use App\Domain\Rent\Competencies;
use App\Models\Contract;
use Carbon\CarbonImmutable;

class CompetencySynchronizer
{
    public function sync(Contract $contract, CarbonImmutable $throughMonth): void
    {
        $items = Competencies::forContract(
            startsOn: CarbonImmutable::parse($contract->starts_on),
            endsOn: $contract->ends_on ? CarbonImmutable::parse($contract->ends_on) : null,
            dueDay: (int) $contract->due_day,
            monthlyRentCents: (int) $contract->monthly_rent_cents,
            throughMonth: $throughMonth,
        );

        foreach ($items as $item) {
            $exists = $contract->competencies()
                ->whereDate('reference_month', $item['reference_month']->toDateString())
                ->exists();

            if ($exists) {
                continue;
            }

            $contract->competencies()->create([
                'reference_month' => $item['reference_month']->toDateString(),
                'due_on' => $item['due_on']->toDateString(),
                'amount_cents' => $item['amount_cents'],
            ]);
        }
    }
}
