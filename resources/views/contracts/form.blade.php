@extends('layouts.app')

@section('content')
<div class="page-shell">
    <div class="container-narrow">
        <div class="page-header">
            <div>
                <p class="eyebrow">Contrato</p>
                <h1 class="page-title">{{ $contract ? 'Editar contrato' : 'Novo contrato' }}</h1>
                <p class="page-subtitle">{{ $property->nickname }} — {{ $property->address }}</p>
            </div>
        </div>

        <form method="POST" action="{{ $contract ? route('contracts.update', $contract) : route('contracts.store', $property) }}" class="panel" novalidate>
            @csrf
            @if ($contract) @method('PUT') @endif
            <div class="panel-body">
                <div class="field">
                    <label class="field-label" for="tenant_name">Nome do inquilino</label>
                    <input class="input" id="tenant_name" name="tenant_name" type="text" value="{{ old('tenant_name', $contract?->tenant_name) }}" required maxlength="120">
                    @error('tenant_name') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="field-row">
                    <div class="field">
                        <label class="field-label" for="tenant_cpf">CPF do inquilino (opcional)</label>
                        <input class="input" id="tenant_cpf" name="tenant_cpf" type="text" value="{{ old('tenant_cpf', $contract?->tenant_cpf) }}" maxlength="14" inputmode="numeric" placeholder="000.000.000-00" oninput="this.value = window.zeloMasks.cpf(this.value)">
                        @error('tenant_cpf') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="monthly_rent_brl">Valor mensal</label>
                        <input class="input" id="monthly_rent_brl" name="monthly_rent_brl" type="text" inputmode="numeric" required
                               value="{{ old('monthly_rent_brl', $contract ? number_format($contract->monthly_rent_cents / 100, 2, ',', '.') : '') }}"
                               placeholder="R$ 0,00"
                               oninput="this.value = window.zeloMasks.brl(this.value)">
                        <span class="field-hint">Valor cheio do aluguel. Sem pró-rata automático.</span>
                        @error('monthly_rent_brl') <span class="field-error">{{ $message }}</span> @enderror
                        @error('monthly_rent_cents') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label class="field-label" for="due_day">Dia do vencimento</label>
                        <input class="input" id="due_day" name="due_day" type="number" min="1" max="28" value="{{ old('due_day', $contract?->due_day) }}" required>
                        <span class="field-hint">De 1 a 28 (para evitar meses sem dia 29, 30 ou 31).</span>
                        @error('due_day') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="starts_on">Início do contrato</label>
                        <input class="input" id="starts_on" name="starts_on" type="date" value="{{ old('starts_on', $contract?->starts_on?->toDateString()) }}" required>
                        @error('starts_on') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label class="field-label" for="ends_on">Fim do contrato (opcional)</label>
                        <input class="input" id="ends_on" name="ends_on" type="date" value="{{ old('ends_on', $contract?->ends_on?->toDateString()) }}">
                        @error('ends_on') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="adjustment_note">Nota de reajuste</label>
                        <input class="input" id="adjustment_note" name="adjustment_note" type="text" value="{{ old('adjustment_note', $contract?->adjustment_note ?? 'Reajuste anual; o usuário informa o novo valor.') }}" maxlength="255">
                        <span class="field-hint">O Zelo não calcula IPCA/IGPM. Você informa o novo valor quando houver reajuste.</span>
                        @error('adjustment_note') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex gap-2 justify-between flex-wrap" style="margin-top:8px;">
                    <a class="btn btn-secondary" href="{{ route('properties.index') }}">Voltar</a>
                    <button type="submit" class="btn btn-primary">Salvar contrato</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
