@extends('layouts.app')

@section('content')
<div class="page-shell">
    <div class="container-page">
        <div class="page-header">
            <div>
                <p class="eyebrow">Quadro do mês</p>
                <h1 class="page-title">Seus aluguéis</h1>
                <p class="page-subtitle">Marque o que foi recebido e emita o recibo quando precisar.</p>
            </div>
            <div class="month-picker no-print">
                <a class="btn btn-secondary btn-sm" href="{{ route('dashboard', ['mes' => $previousMonth->format('Y-m')]) }}" aria-label="Mês anterior">
                    <span aria-hidden="true">←</span>
                </a>
                <span class="month-picker-label">{{ ucfirst($month->locale('pt_BR')->translatedFormat('F \d\e Y')) }}</span>
                <a class="btn btn-secondary btn-sm" href="{{ route('dashboard', ['mes' => $nextMonth->format('Y-m')]) }}" aria-label="Próximo mês">
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>

        <div class="summary-grid" aria-label="Resumo do mês">
            <div class="summary-card">
                <p class="summary-label">A receber no mês</p>
                <p class="summary-value mono-num">R$ {{ number_format($summary['due_cents'] / 100, 2, ',', '.') }}</p>
            </div>
            <div class="summary-card">
                <p class="summary-label">Recebido</p>
                <p class="summary-value mono-num ok">R$ {{ number_format($summary['received_cents'] / 100, 2, ',', '.') }}</p>
            </div>
            <div class="summary-card">
                <p class="summary-label">Atrasado</p>
                <p class="summary-value mono-num {{ $summary['late_cents'] > 0 ? 'danger' : '' }}">R$ {{ number_format($summary['late_cents'] / 100, 2, ',', '.') }}</p>
            </div>
        </div>

        @if ($adjustmentReminders->isNotEmpty())
            <div class="alert alert-info" role="status">
                <p style="font-weight:500; margin-bottom:4px;">Mês de aniversário do contrato</p>
                <p class="small">
                    @foreach ($adjustmentReminders as $contract)
                        <span style="display:block;">
                            {{ $contract->property->nickname }} ({{ $contract->tenant_name }}): reajuste anual; informe o novo valor se houver mudança.
                            <a href="{{ route('contracts.show', $contract) }}" style="text-decoration:underline; text-underline-offset:3px;">Abrir histórico</a>
                        </span>
                    @endforeach
                </p>
            </div>
        @endif

        @if (count($items) === 0)
            <div class="panel">
                <div class="empty-state">
                    <p class="empty-state-title">Nenhuma competência neste mês.</p>
                    <p>Cadastre um imóvel e um contrato para ver o quadro.</p>
                    <p style="margin-top:16px;"><a class="btn btn-primary" href="{{ route('properties.index') }}">Ir para imóveis</a></p>
                </div>
            </div>
        @else
            <div class="tag-board">
                @foreach ($items as $item)
                    @php
                        $competency = $item['competency'];
                        $contract = $item['contract'];
                        $property = $item['property'];
                        $status = $item['status'];
                        $stampClass = $status === 'recebido' ? 'stamp-paid' : ($status === 'atrasado' ? 'stamp-late' : 'stamp-pending');
                        $statusLabel = $status === 'recebido' ? 'Recebido' : ($status === 'atrasado' ? 'Atrasado' : 'Aguardando');
                    @endphp
                    <article class="key-tag key-tag--{{ $status }}" aria-label="{{ $property->nickname }}, {{ $statusLabel }}">
                        <div class="key-tag-top">
                            <div style="min-width:0;">
                                <p class="key-tag-name">{{ $property->nickname }}</p>
                                <p class="key-tag-tenant">{{ $contract->tenant_name }}</p>
                            </div>
                            <span class="stamp {{ $stampClass }}">
                                <span class="stamp-dot" aria-hidden="true"></span>
                                <span>{{ $statusLabel }}</span>
                            </span>
                        </div>

                        <p class="key-tag-value">R$ {{ number_format($competency->amount_cents / 100, 2, ',', '.') }}</p>
                        <p class="key-tag-due">
                            Vencimento: dia {{ $competency->due_on->format('d/m/Y') }}
                            @if ($competency->isPaid())
                                · recebido em {{ $competency->received_at?->format('d/m/Y') }} ({{ $competency->payment_method }})
                            @endif
                        </p>

                        <div class="key-tag-actions no-print">
                            @if (! $competency->isPaid())
                                <button
                                    type="button"
                                    class="btn btn-primary btn-sm"
                                    @click="$dispatch('zelo-receive', { action: @js(route('competencies.receive', $competency)), label: @js('Marcar '.$property->nickname.' como recebido'), receivedAt: @js($today->toDateString()), trigger: $el })"
                                >
                                    Marcar recebido
                                </button>
                            @endif

                            @if ($competency->isPaid() && ! $competency->receipt)
                                <form method="POST" action="{{ route('receipts.store', $competency) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-sm">Emitir recibo</button>
                                </form>
                            @endif

                            @if ($competency->receipt)
                                <a class="btn btn-secondary btn-sm" href="{{ route('receipts.show', $competency->receipt) }}">Ver recibo</a>
                            @endif

                            <a class="btn btn-ghost btn-sm" href="{{ route('contracts.show', $contract) }}">Histórico</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
