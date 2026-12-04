<?php

namespace App\Http\Controllers;

use App\Models\Competency;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CompetencyController extends Controller
{
    public function receive(Request $request, Competency $competency): RedirectResponse
    {
        $this->authorize('update', $competency);

        $data = $request->validate([
            'received_at' => ['required', 'date'],
            'payment_method' => ['required', 'string', Rule::in(Competency::PAYMENT_METHODS)],
        ], [
            'received_at.required' => 'Informe a data do recebimento.',
            'received_at.date' => 'A data do recebimento é inválida.',
            'payment_method.required' => 'Informe a forma de recebimento.',
            'payment_method.in' => 'A forma de recebimento é inválida.',
        ]);

        $competency->update($data);

        return back()->with('status', 'Recebimento registrado.');
    }

    public function undoReceive(Competency $competency): RedirectResponse
    {
        $this->authorize('update', $competency);

        if ($competency->receipt) {
            return back()->withErrors(['competency' => 'Cancele o recibo antes de desfazer o recebimento.']);
        }

        $competency->update([
            'received_at' => null,
            'payment_method' => null,
        ]);

        return back()->with('status', 'Recebimento desfeito.');
    }

    public function updateAmount(Request $request, Competency $competency): RedirectResponse
    {
        $this->authorize('update', $competency);

        $data = $request->validate([
            'amount_brl' => ['required', 'string'],
            'apply_forward' => ['nullable', 'boolean'],
        ], [
            'amount_brl.required' => 'Informe o valor.',
        ]);

        $cents = $this->parseBrlToCents($data['amount_brl']);
        if ($cents === null || $cents <= 0) {
            return back()->withErrors(['amount_brl' => 'Informe um valor válido maior que zero.']);
        }

        $competency->update(['amount_cents' => $cents]);

        if ($request->boolean('apply_forward')) {
            $referenceMonth = CarbonImmutable::parse($competency->reference_month);
            Competency::query()
                ->where('contract_id', $competency->contract_id)
                ->whereDate('reference_month', '>', $referenceMonth->toDateString())
                ->whereNull('received_at')
                ->update(['amount_cents' => $cents]);
        }

        return back()->with('status', 'Valor atualizado.');
    }

    private function parseBrlToCents(string $value): ?int
    {
        $clean = preg_replace('/[^\d,.\s]/', '', $value);
        if ($clean === null) {
            return null;
        }
        $clean = str_replace(['.', ' '], '', trim($clean));
        $clean = str_replace(',', '.', $clean);
        if ($clean === '' || ! is_numeric($clean)) {
            return null;
        }

        return (int) round(((float) $clean) * 100);
    }
}
