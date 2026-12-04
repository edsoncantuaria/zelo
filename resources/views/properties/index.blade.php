@extends('layouts.app')

@section('content')
<div class="page-shell">
    <div class="container-page">
        <div class="page-header">
            <div>
                <p class="eyebrow">Cadastro</p>
                <h1 class="page-title">Imóveis e contratos</h1>
                <p class="page-subtitle">Cada imóvel pode ter um contrato ativo por vez. O histórico de competências fica no contrato.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('properties.create') }}">Novo imóvel</a>
        </div>

        @if ($properties->isEmpty())
            <div class="panel">
                <div class="empty-state">
                    <p class="empty-state-title">Nenhum imóvel cadastrado.</p>
                    <p>Cadastre o primeiro imóvel para começar.</p>
                </div>
            </div>
        @else
            <div style="display:grid; gap:20px;">
                @foreach ($properties as $property)
                    <section class="panel" aria-labelledby="property-{{ $property->id }}">
                        <div class="panel-header">
                            <div>
                                <h2 class="panel-title" id="property-{{ $property->id }}">{{ $property->nickname }}</h2>
                                <p class="muted small">{{ $property->address }} — {{ $property->city }}/{{ $property->state }}</p>
                                @if ($property->notes)
                                    <p class="muted small" style="margin-top:4px;">{{ $property->notes }}</p>
                                @endif
                            </div>
                            <div class="flex gap-2 flex-wrap no-print">
                                <a class="btn btn-secondary btn-sm" href="{{ route('properties.edit', $property) }}">Editar imóvel</a>
                                <a class="btn btn-primary btn-sm" href="{{ route('contracts.create', $property) }}">Novo contrato</a>
                            </div>
                        </div>
                        <div class="panel-body" style="padding-top:0;">
                            @if ($property->contracts->isEmpty())
                                <p class="muted small" style="padding-top:16px;">Nenhum contrato cadastrado.</p>
                            @else
                                <div class="list" style="margin-top:16px;">
                                    @foreach ($property->contracts as $contract)
                                        <div class="list-row">
                                            <div>
                                                <p class="list-title">{{ $contract->tenant_name }}</p>
                                                <p class="list-meta">
                                                    R$ {{ number_format($contract->monthly_rent_cents / 100, 2, ',', '.') }}
                                                    · vence dia {{ $contract->due_day }}
                                                    · início {{ $contract->starts_on->format('d/m/Y') }}
                                                    @if ($contract->ends_on)
                                                        · fim {{ $contract->ends_on->format('d/m/Y') }}
                                                    @else
                                                        · ativo
                                                    @endif
                                                </p>
                                            </div>
                                            <div class="flex gap-2 flex-wrap no-print">
                                                <a class="btn btn-secondary btn-sm" href="{{ route('contracts.show', $contract) }}">Histórico</a>
                                                <a class="btn btn-ghost btn-sm" href="{{ route('contracts.edit', $contract) }}">Editar</a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </section>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
