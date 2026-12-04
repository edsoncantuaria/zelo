@extends('layouts.app')

@section('content')
<div class="page-shell" x-data="{
    endOpen: false,
    openEnd() { this.endOpen = true; this.$nextTick(() => { const d = this.$refs.endDialog; if (d && !d.open) d.showModal(); this.$refs.endsOn?.focus(); }); },
    closeEnd() { const d = this.$refs.endDialog; if (d && d.open) d.close(); this.endOpen = false; }
}">
    <div class="container-page">
        <div class="page-header">
            <div>
                <p class="eyebrow">Contrato</p>
                <h1 class="page-title">{{ $contract->property->nickname }}</h1>
                <p class="page-subtitle">
                    {{ $contract->tenant_name }}
                    · R$ {{ number_format($contract->monthly_rent_cents / 100, 2, ',', '.') }}
                    · vence dia {{ $contract->due_day }}
                </p>
                <p class="muted small" style="margin-top:8px;">
                    Início {{ $contract->starts_on->format('d/m/Y') }}
                    @if ($contract->ends_on)
                        · fim {{ $contract->ends_on->format('d/m/Y') }}
                    @else
                        · contrato ativo
                    @endif
                    · {{ $contract->adjustment_note }}
                </p>
            </div>
            <div class="flex gap-2 flex-wrap no-print">
                <a class="btn btn-secondary" href="{{ route('contracts.edit', $contract) }}">Editar contrato</a>
                @if (! $contract->ends_on)
                    <button type="button" class="btn btn-danger" @click="openEnd()">Encerrar contrato</button>
                @endif
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Histórico de competências</h2>
                    <p class="muted small">Ajuste o valor de uma competência quando houver reajuste.</p>
                </div>
            </div>
            <div class="panel-body" style="padding:0;">
                @if ($contract->competencies->isEmpty())
                    <div class="empty-state">
                        <p>Nenhuma competência gerada ainda.</p>
                    </div>
                @else
                    <div class="list" style="border:0; border-radius:0;">
                        @foreach ($contract->competencies as $competency)
                            @php
                                $status = $competency->status($today);
                                $stampClass = $status === 'recebido' ? 'stamp-paid' : ($status === 'atrasado' ? 'stamp-late' : 'stamp-pending');
                                $statusLabel = $status === 'recebido' ? 'Recebido' : ($status === 'atrasado' ? 'Atrasado' : 'Aguardando');
                            @endphp
                            <div class="list-row">
                                <div>
                                    <p class="list-title">{{ ucfirst($competency->reference_month->locale('pt_BR')->translatedFormat('F/Y')) }}</p>
                                    <p class="list-meta">
                                        Vencimento {{ $competency->due_on->format('d/m/Y') }}
                                        · <span class="mono-num">R$ {{ number_format($competency->amount_cents / 100, 2, ',', '.') }}</span>
                                        @if ($competency->isPaid())
                                            · recebido em {{ $competency->received_at?->format('d/m/Y') }} ({{ $competency->payment_method }})
                                        @endif
                                    </p>
                                </div>
                                <div class="flex gap-2 flex-wrap items-center no-print">
                                    <span class="stamp {{ $stampClass }}">
                                        <span class="stamp-dot" aria-hidden="true"></span>
                                        <span>{{ $statusLabel }}</span>
                                    </span>

                                    @if (! $competency->isPaid())
                                        <button
                                            type="button"
                                            class="btn btn-secondary btn-sm"
                                            @click="$dispatch('zelo-receive', { action: @js(route('competencies.receive', $competency)), label: @js('Marcar '.$competency->reference_month->format('m/Y').' como recebido'), receivedAt: @js($today->toDateString()), trigger: $el })"
                                        >Receber</button>
                                    @endif

                                    <button
                                        type="button"
                                        class="btn btn-ghost btn-sm"
                                        @click="$dispatch('zelo-adjust', { action: @js(route('competencies.update-amount', $competency)), label: @js('Ajustar valor de '.$competency->reference_month->format('m/Y')), amountBrl: @js(number_format($competency->amount_cents / 100, 2, ',', '.')), trigger: $el })"
                                    >Ajustar valor</button>

                                    @if ($competency->isPaid() && ! $competency->receipt)
                                        <form method="POST" action="{{ route('receipts.store', $competency) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-sm">Emitir recibo</button>
                                        </form>
                                    @endif

                                    @if ($competency->receipt)
                                        <a class="btn btn-secondary btn-sm" href="{{ route('receipts.show', $competency->receipt) }}">Recibo</a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <dialog class="modal-native" x-ref="endDialog" @cancel.prevent="closeEnd()">
        <div class="modal-backdrop" @click.self="closeEnd()">
            <div class="modal" aria-labelledby="end-title">
                <h2 class="modal-title" id="end-title">Encerrar contrato</h2>
                <p class="modal-body">Informe a data de encerramento. As competências já geradas permanecem no histórico.</p>
                <form method="POST" action="{{ route('contracts.end', $contract) }}">
                    @csrf
                    <div class="field">
                        <label class="field-label" for="ends_on">Data de encerramento</label>
                        <input class="input" id="ends_on" name="ends_on" type="date" required x-ref="endsOn" value="{{ now('America/Sao_Paulo')->toDateString() }}">
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn btn-secondary" @click="closeEnd()">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Encerrar contrato</button>
                    </div>
                </form>
            </div>
        </div>
    </dialog>
</div>
@endsection
