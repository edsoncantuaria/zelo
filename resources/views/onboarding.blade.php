@extends('layouts.app')

@section('content')
<div class="page-shell">
    <div class="container-narrow">
        <div class="page-header">
            <div>
                <p class="eyebrow">Primeiros passos</p>
                <h1 class="page-title">Vamos preparar seu quadro.</h1>
                <p class="page-subtitle">Comece com seus dados e o primeiro imóvel. Depois você pode cadastrar os outros.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('onboarding.store') }}" class="panel" novalidate>
            @csrf
            <div class="panel-body">
                <h2 class="panel-title" style="margin-bottom:16px;">Seus dados como locador</h2>
                <div class="field">
                    <label class="field-label" for="name">Nome completo</label>
                    <input class="input" id="name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" required maxlength="120" autocomplete="name" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name') <span class="field-error" id="name-error" role="alert">{{ $message }}</span> @enderror
                </div>
                <div class="field-row">
                    <div class="field">
                        <label class="field-label" for="cpf">CPF (opcional)</label>
                        <input class="input" id="cpf" name="cpf" type="text" value="{{ old('cpf') }}" maxlength="14" inputmode="numeric" autocomplete="off" placeholder="000.000.000-00" oninput="this.value = window.zeloMasks.cpf(this.value)" @error('cpf') aria-invalid="true" aria-describedby="cpf-error" @enderror>
                        @error('cpf') <span class="field-error" id="cpf-error" role="alert">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="landlord_city">Cidade</label>
                        <input class="input" id="landlord_city" name="landlord_city" type="text" value="{{ old('landlord_city') }}" maxlength="120" autocomplete="address-level2" placeholder="Sua cidade" @error('landlord_city') aria-invalid="true" aria-describedby="landlord_city-error" @enderror>
                        @error('landlord_city') <span class="field-error" id="landlord_city-error" role="alert">{{ $message }}</span> @enderror
                    </div>
                </div>

                <hr style="border:0; border-top:1px solid var(--hairline); margin: 24px 0;">

                <h2 class="panel-title" style="margin-bottom:16px;">Primeiro imóvel</h2>
                <div class="field">
                    <label class="field-label" for="nickname">Apelido do imóvel</label>
                    <input class="input" id="nickname" name="nickname" type="text" value="{{ old('nickname') }}" required maxlength="80" placeholder="Ex.: Casa do Cedro, Apto. 302" @error('nickname') aria-invalid="true" aria-describedby="nickname-error" @enderror>
                    @error('nickname') <span class="field-error" id="nickname-error" role="alert">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label class="field-label" for="address">Endereço</label>
                    <input class="input" id="address" name="address" type="text" value="{{ old('address') }}" required maxlength="255" autocomplete="street-address" @error('address') aria-invalid="true" aria-describedby="address-error" @enderror>
                    @error('address') <span class="field-error" id="address-error" role="alert">{{ $message }}</span> @enderror
                </div>
                <div class="field-row">
                    <div class="field">
                        <label class="field-label" for="property_city">Cidade do imóvel</label>
                        <input class="input" id="property_city" name="property_city" type="text" value="{{ old('property_city') }}" required maxlength="120" @error('property_city') aria-invalid="true" aria-describedby="property_city-error" @enderror>
                        @error('property_city') <span class="field-error" id="property_city-error" role="alert">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="state">UF</label>
                        <select class="select" id="state" name="state" required @error('state') aria-invalid="true" aria-describedby="state-error" @enderror>
                            <option value="">Selecione</option>
                            @foreach (['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'] as $uf)
                                <option value="{{ $uf }}" @selected(old('state') === $uf)>{{ $uf }}</option>
                            @endforeach
                        </select>
                        @error('state') <span class="field-error" id="state-error" role="alert">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="field">
                    <label class="field-label" for="notes">Observações (opcional)</label>
                    <textarea class="input" id="notes" name="notes" maxlength="1000" @error('notes') aria-invalid="true" aria-describedby="notes-error" @enderror>{{ old('notes') }}</textarea>
                    @error('notes') <span class="field-error" id="notes-error" role="alert">{{ $message }}</span> @enderror
                </div>

                <div style="display:flex; gap:12px; justify-content:flex-end; margin-top:8px; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary">Criar meu quadro</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
