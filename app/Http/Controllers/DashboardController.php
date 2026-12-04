<?php

namespace App\Http\Controllers;

use App\Models\Competency;
use App\Models\Contract;
use App\Services\CompetencySynchronizer;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, CompetencySynchronizer $synchronizer): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->properties()->exists()) {
            return redirect()->route('onboarding');
        }

        $monthParam = $request->query('mes');
        $month = $this->parseMonth($monthParam);
        $today = CarbonImmutable::today('America/Sao_Paulo');

        $contracts = Contract::query()
            ->whereHas('property', fn ($q) => $q->where('user_id', $user->id))
            ->with(['property', 'competencies' => function ($q) use ($month): void {
                $q->whereDate('reference_month', $month->toDateString())
                    ->with('receipt');
            }])
            ->orderBy('id')
            ->get();

        foreach ($contracts as $contract) {
            $synchronizer->sync($contract, $month);
        }

        // Reload competencies for the selected month after sync.
        $contracts = Contract::query()
            ->whereHas('property', fn ($q) => $q->where('user_id', $user->id))
            ->with(['property', 'competencies' => function ($q) use ($month): void {
                $q->whereDate('reference_month', $month->toDateString())
                    ->with('receipt');
            }])
            ->orderBy('id')
            ->get();

        $items = [];
        $summary = [
            'due_cents' => 0,
            'received_cents' => 0,
            'late_cents' => 0,
        ];

        foreach ($contracts as $contract) {
            $competency = $contract->competencies->first();
            if (! $competency) {
                continue;
            }

            $status = $competency->status($today);
            $items[] = [
                'contract' => $contract,
                'property' => $contract->property,
                'competency' => $competency,
                'status' => $status,
            ];

            $summary['due_cents'] += $competency->amount_cents;
            if ($status === Competency::STATUS_PAID) {
                $summary['received_cents'] += $competency->amount_cents;
            }
            if ($status === Competency::STATUS_LATE) {
                $summary['late_cents'] += $competency->amount_cents;
            }
        }

        $adjustmentReminders = $contracts
            ->filter(function (Contract $contract) use ($month): bool {
                $start = CarbonImmutable::parse($contract->starts_on)->startOfMonth();
                if ($month->lessThanOrEqualTo($start)) {
                    return false;
                }

                return (int) $start->month === (int) $month->month;
            })
            ->values();

        return view('dashboard', [
            'month' => $month,
            'previousMonth' => $month->subMonthNoOverflow(),
            'nextMonth' => $month->addMonthNoOverflow(),
            'items' => $items,
            'summary' => $summary,
            'adjustmentReminders' => $adjustmentReminders,
            'today' => $today,
        ]);
    }

    private function parseMonth(mixed $value): CarbonImmutable
    {
        if (is_string($value) && preg_match('/^\d{4}-\d{2}$/', $value) === 1) {
            return CarbonImmutable::createFromFormat('Y-m-d', $value.'-01', 'America/Sao_Paulo')->startOfMonth();
        }

        return CarbonImmutable::today('America/Sao_Paulo')->startOfMonth();
    }
}
