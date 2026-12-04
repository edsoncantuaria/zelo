@extends('layouts.app')

@section('content')
<div class="page-shell">
    <div class="container-narrow">
        <div class="page-header">
            <div>
                <p class="eyebrow">Imóvel</p>
                <h1 class="page-title">{{ $property ? 'Editar imóvel' : 'Novo imóvel' }}</h1>
            </div>
        </div>

        <form method="POST" action="{{ $property ? route('properties.update', $property) : route('properties.store') }}" class="panel" novalidate>
            @csrf
            @if ($property) @method('PUT') @endif
            <div class="panel-body">
                <div class="field">
                    <label class="field-label" for="nickname">Apelido do imóvel</label>
                    <input class="input" id="nickname" name="nickname" type="text" value="{{ old('nickname', $property?->nickname) }}" required maxlength="80">
                    @error('nickname') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label class="field-label" for="address">Endereço</label>
                    <input class="input" id="address" name="address" type="text" value="{{ old('address', $property?->address) }}" required maxlength="255">
                    @error('address') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="field-row">
                    <div class="field">
                        <label class="field-label" for="city">Cidade</label>
                        <input class="input" id="city" name="city" type="text" value="{{ old('city', $property?->city) }}" required maxlength="120">
                        @error('city') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="field">
                        <label class="field-label" for="state">UF</label>
                        <select class="select" id="state" name="state" required>
                            <option value="">Selecione</option>
                            @foreach (['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'] as $uf)
                                <option value="{{ $uf }}" @selected(old('state', $property?->state) === $uf)>{{ $uf }}</option>
                            @endforeach
                        </select>
                        @error('state') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="field">
                    <label class="field-label" for="notes">Observações (opcional)</label>
                    <textarea class="input" id="notes" name="notes" maxlength="1000">{{ old('notes', $property?->notes) }}</textarea>
                    @error('notes') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="flex gap-2 justify-between flex-wrap" style="margin-top:8px;">
                    <a class="btn btn-secondary" href="{{ route('properties.index') }}">Voltar</a>
                    <button type="submit" class="btn btn-primary">Salvar imóvel</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
