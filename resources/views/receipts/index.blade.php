@extends('layouts.app')

@section('content')
<div class="page-shell">
    <div class="container-page">
        <div class="page-header">
            <div>
                <p class="eyebrow">Documentos</p>
                <h1 class="page-title">Recibos</h1>
                <p class="page-subtitle">Recibos emitidos, com PDF e link para o inquilino.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('receipts.index') }}" class="panel" style="margin-bottom:20px;">
            <div class="panel-body" style="display:flex; gap:12px; align-items:end; flex-wrap:wrap;">
                <div class="field" style="margin:0; flex:1 1 220px;">
                    <label class="field-label" for="q">Buscar</label>
                    <input class="input" id="q" name="q" type="search" value="{{ $search }}" placeholder="Número, inquilino ou imóvel">
                </div>
                <button type="submit" class="btn btn-secondary">Buscar</button>
            </div>
        </form>

        @if ($receipts->isEmpty())
            <div class="panel">
                <div class="empty-state">
                    <p class="empty-state-title">Nenhum recibo encontrado.</p>
                    <p>Quando você marcar um aluguel como recebido, poderá emitir o recibo.</p>
                </div>
            </div>
        @else
            <div class="list">
                @foreach ($receipts as $receipt)
                    <div class="list-row">
                        <div>
                            <p class="list-title">
                                {{ $receipt->number }}
                                @if ($receipt->isCancelled())
                                    <span style="color:var(--danger); font-size:0.82rem; font-weight:600;">(cancelado)</span>
                                @endif
                            </p>
                            <p class="list-meta">
                                {{ $receipt->property_nickname }} · {{ $receipt->tenant_name }}
                                · {{ $receipt->period_label }}
                                · <span class="mono-num">R$ {{ number_format($receipt->amount_cents / 100, 2, ',', '.') }}</span>
                            </p>
                        </div>
                        <div class="flex gap-2 flex-wrap no-print">
                            <a class="btn btn-secondary btn-sm" href="{{ route('receipts.show', $receipt) }}">Ver</a>
                            <a class="btn btn-ghost btn-sm" href="{{ route('receipts.pdf', $receipt) }}">PDF</a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div style="margin-top:16px;">
                {{ $receipts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
