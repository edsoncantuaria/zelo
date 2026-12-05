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
                    <input class="input" id="tenant_name" name="tenant_name" type="text" value="{{ old('tenant_name', $contract?->tenant_name) }}" required maxlength="120" @error('tenant_name') aria-invalid="true" aria-describedby="tenant_name-error" @enderror>
                    @error('tenant_name') <span class="field-error" id="tenant_name-error" role="alert">{{ $message }}</span> @enderror
                </div>
                <div class="field-row">
                    <div class="field" x-data="documentField('{{ route('cnpj.show', ['cnpj' => '__CNPJ__'], false) }}')" x-init="value = $refs.doc.value">
                        <label class="field-label" for="tenant_document">CPF ou CNPJ do inquilino (opcional)</label>
                        <div class="input-group">
                            <input class="input" id="tenant_document" name="tenant_document" type="text" x-ref="doc" x-model="value" @input="mask()" value="{{ old('tenant_document', $contract?->tenant_document) }}" maxlength="18" inputmode="numeric" placeholder="CPF ou CNPJ" aria-describedby="tenant_document_status @error('tenant_document') tenant_document-error @enderror" @error('tenant_document') aria-invalid="true" @enderror>
                            <button type="button" class="btn btn-secondary" x-show="isCnpj()" x-cloak @click="lookup()" :disabled="loading" x-text="loading ? 'Buscando...' : 'Buscar CNPJ'"></button>
                        </div>
                        <span class="field-hint" id="tenant_document_status" role="status" aria-live="polite" x-text="status"></span>
                        @error('tenant_document') <span class="field-error" id="tenant_document-error" role="alert">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="monthly_rent_brl">Valor mensal</label>
                        <input class="input" id="monthly_rent_brl" name="monthly_rent_brl" type="text" inputmode="numeric" required
                               value="{{ old('monthly_rent_brl', $contract ? number_format($contract->monthly_rent_cents / 100, 2, ',', '.') : '') }}"
                               placeholder="R$ 0,00"
                               oninput="this.value = window.zeloMasks.brl(this.value)"
                               @error('monthly_rent_brl') aria-invalid="true" aria-describedby="monthly_rent_brl-error" @enderror
                               @error('monthly_rent_cents') aria-invalid="true" aria-describedby="monthly_rent_cents-error" @enderror>
                        <span class="field-hint">Valor cheio do aluguel. Sem pró-rata automático.</span>
                        @error('monthly_rent_brl') <span class="field-error" id="monthly_rent_brl-error" role="alert">{{ $message }}</span> @enderror
                        @error('monthly_rent_cents') <span class="field-error" id="monthly_rent_cents-error" role="alert">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label class="field-label" for="due_day">Dia do vencimento</label>
                        <input class="input" id="due_day" name="due_day" type="number" min="1" max="28" value="{{ old('due_day', $contract?->due_day) }}" required @error('due_day') aria-invalid="true" aria-describedby="due_day-error" @enderror>
                        <span class="field-hint">De 1 a 28 (para evitar meses sem dia 29, 30 ou 31).</span>
                        @error('due_day') <span class="field-error" id="due_day-error" role="alert">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="starts_on">Início do contrato</label>
                        <input class="input" id="starts_on" name="starts_on" type="date" value="{{ old('starts_on', $contract?->starts_on?->toDateString()) }}" required @error('starts_on') aria-invalid="true" aria-describedby="starts_on-error" @enderror>
                        @error('starts_on') <span class="field-error" id="starts_on-error" role="alert">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="field-row">
                    <div class="field">
                        <label class="field-label" for="ends_on">Fim do contrato (opcional)</label>
                        <input class="input" id="ends_on" name="ends_on" type="date" value="{{ old('ends_on', $contract?->ends_on?->toDateString()) }}" @error('ends_on') aria-invalid="true" aria-describedby="ends_on-error" @enderror>
                        @error('ends_on') <span class="field-error" id="ends_on-error" role="alert">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="adjustment_note">Nota de reajuste</label>
                        <input class="input" id="adjustment_note" name="adjustment_note" type="text" value="{{ old('adjustment_note', $contract?->adjustment_note ?? 'Reajuste anual; o usuário informa o novo valor.') }}" maxlength="255" @error('adjustment_note') aria-invalid="true" aria-describedby="adjustment_note-error" @enderror>
                        <span class="field-hint">O Zelo não calcula IPCA/IGPM. Você informa o novo valor quando houver reajuste.</span>
                        @error('adjustment_note') <span class="field-error" id="adjustment_note-error" role="alert">{{ $message }}</span> @enderror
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
