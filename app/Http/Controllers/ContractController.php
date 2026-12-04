<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContractRequest;
use App\Models\Contract;
use App\Models\Property;
use App\Services\CompetencySynchronizer;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContractController extends Controller
{
    public function create(Property $property): View
    {
        $this->authorize('view', $property);

        return view('contracts.form', [
            'property' => $property,
            'contract' => null,
        ]);
    }

    public function store(ContractRequest $request, Property $property, CompetencySynchronizer $synchronizer): RedirectResponse
    {
        $this->authorize('update', $property);

        $data = $request->validated();
        $data['property_id'] = $property->id;

        $contract = Contract::query()->create($data);
        $synchronizer->sync($contract, CarbonImmutable::today('America/Sao_Paulo')->startOfMonth());

        return redirect()->route('properties.index')->with('status', 'Contrato cadastrado.');
    }

    public function edit(Contract $contract): View
    {
        $this->authorize('view', $contract);

        $contract->load('property');

        return view('contracts.form', [
            'property' => $contract->property,
            'contract' => $contract,
        ]);
    }

    public function update(ContractRequest $request, Contract $contract, CompetencySynchronizer $synchronizer): RedirectResponse
    {
        $this->authorize('update', $contract);

        $contract->update($request->validated());
        $synchronizer->sync($contract, CarbonImmutable::today('America/Sao_Paulo')->startOfMonth());

        return redirect()->route('contracts.show', $contract)->with('status', 'Contrato atualizado.');
    }

    public function show(Contract $contract): View
    {
        $this->authorize('view', $contract);

        $contract->load(['property', 'competencies' => fn ($q) => $q->orderByDesc('reference_month')->with('receipt')]);

        return view('contracts.show', [
            'contract' => $contract,
            'today' => CarbonImmutable::today('America/Sao_Paulo'),
        ]);
    }

    public function end(Request $request, Contract $contract): RedirectResponse
    {
        $this->authorize('update', $contract);

        $startsOn = CarbonImmutable::parse($contract->starts_on);
        $data = $request->validate([
            'ends_on' => ['required', 'date', 'after_or_equal:'.$startsOn->toDateString()],
        ], [
            'ends_on.required' => 'Informe a data de encerramento.',
            'ends_on.date' => 'A data de encerramento é inválida.',
            'ends_on.after_or_equal' => 'O encerramento não pode ser anterior ao início do contrato.',
        ]);

        $contract->update(['ends_on' => $data['ends_on']]);

        return back()->with('status', 'Contrato encerrado.');
    }
}
