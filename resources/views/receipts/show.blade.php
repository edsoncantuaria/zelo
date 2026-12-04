@extends('layouts.app')

@section('content')
<div class="page-shell" x-data="{
    copied: false,
    copyLink() {
        const url = @js($signedUrl);
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(() => { this.copied = true; setTimeout(() => this.copied = false, 2000); }).catch(() => { this.fallbackCopy(url); });
        } else {
            this.fallbackCopy(url);
        }
    },
    fallbackCopy(url) {
        const el = document.createElement('textarea');
        el.value = url;
        el.setAttribute('readonly', '');
        el.style.position = 'absolute';
        el.style.left = '-9999px';
        document.body.appendChild(el);
        el.select();
        document.execCommand('copy');
        document.body.removeChild(el);
        this.copied = true;
        setTimeout(() => this.copied = false, 2000);
    },
    cancelOpen: false,
    openCancel() { this.cancelOpen = true; this.$nextTick(() => { const d = this.$refs.cancelDialog; if (d && !d.open) d.showModal(); this.$refs.cancelReason?.focus(); }); },
    closeCancel() { const d = this.$refs.cancelDialog; if (d && d.open) d.close(); this.cancelOpen = false; }
}">
    <div class="container-page">
        <div class="page-header">
            <div>
                <p class="eyebrow">Recibo</p>
                <h1 class="page-title">{{ $receipt->number }}</h1>
                <p class="page-subtitle">{{ $receipt->property_nickname }} · {{ $receipt->tenant_name }} · {{ $receipt->period_label }}</p>
            </div>
            <div class="flex gap-2 flex-wrap no-print">
                <a class="btn btn-secondary" href="{{ route('receipts.index') }}">Voltar</a>
                <a class="btn btn-primary" href="{{ route('receipts.pdf', $receipt) }}">Baixar PDF</a>
            </div>
        </div>

        <div style="display:grid; grid-template-columns: minmax(0, 340px) minmax(0, 1fr); gap:24px; align-items:start;" class="receipt-layout">
            <div class="panel no-print">
                <div class="panel-body">
                    <h2 class="panel-title" style="margin-bottom:16px;">Ações</h2>

                    <div style="display:grid; gap:10px;">
                        <a class="btn btn-secondary" href="{{ route('receipts.pdf', $receipt) }}">Baixar PDF</a>
                        <button type="button" class="btn btn-secondary" @click="copyLink()">
                            <span x-text="copied ? 'Link copiado' : 'Copiar link assinado'"></span>
                        </button>
                        <button type="button" class="btn btn-secondary" @click="window.print()">Imprimir</button>
                    </div>

                    <hr style="border:0; border-top:1px solid var(--hairline); margin:20px 0;">

                    <dl style="display:grid; gap:10px; font-size:0.92rem;">
                        <div>
                            <dt class="muted">Status</dt>
                            <dd>{{ $receipt->isCancelled() ? 'Cancelado' : 'Ativo' }}</dd>
                        </div>
                        <div>
                            <dt class="muted">Reimpressões (downloads de PDF)</dt>
                            <dd class="mono-num">{{ $receipt->reprint_count }}</dd>
                        </div>
                        <div>
                            <dt class="muted">Link público</dt>
                            <dd class="small" style="word-break:break-word;">Válido por 30 dias a partir da geração.</dd>
                        </div>
                    </dl>

                    @if (! $receipt->isCancelled())
                        <hr style="border:0; border-top:1px solid var(--hairline); margin:20px 0;">
                        <button type="button" class="btn btn-danger" @click="openCancel()">Cancelar recibo</button>
                    @endif
                </div>
            </div>

            <div>
                @include('receipts._paper', ['receipt' => $receipt])
            </div>
        </div>
    </div>

    <dialog class="modal-native" x-ref="cancelDialog" @cancel.prevent="closeCancel()">
        <div class="modal-backdrop" @click.self="closeCancel()">
            <div class="modal" aria-labelledby="cancel-title">
                <h2 class="modal-title" id="cancel-title">Cancelar recibo</h2>
                <p class="modal-body">O recibo continuará listado, mas ficará marcado como cancelado. Essa ação não apaga o histórico.</p>
                <form method="POST" action="{{ route('receipts.cancel', $receipt) }}">
                    @csrf
                    <div class="field">
                        <label class="field-label" for="cancel_reason">Motivo do cancelamento</label>
                        <textarea class="input" id="cancel_reason" name="cancel_reason" required maxlength="500" x-ref="cancelReason" placeholder="Ex.: valor informado incorretamente"></textarea>
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn btn-secondary" @click="closeCancel()">Voltar</button>
                        <button type="submit" class="btn btn-danger">Cancelar recibo</button>
                    </div>
                </form>
            </div>
        </div>
    </dialog>
</div>

<style nonce="{{ app()->bound('csp_nonce') ? app('csp_nonce') : '' }}">
@media (max-width: 980px) {
    .receipt-layout { grid-template-columns: 1fr !important; }
}
</style>
@endsection
