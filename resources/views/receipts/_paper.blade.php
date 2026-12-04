<div class="receipt-paper">
    @if ($receipt->isCancelled())
        <p class="receipt-cancelled">Cancelado</p>
    @endif

    <div class="receipt-paper-header">
        <div>
            <p class="eyebrow" style="margin-bottom:6px;">Recibo de aluguel</p>
            <h1 class="receipt-paper-title">Recibo</h1>
            <p class="receipt-paper-number">Número {{ $receipt->number }}</p>
        </div>
        <div style="text-align:right;">
            <p class="receipt-field-label">Emissão</p>
            <p class="receipt-field-value">{{ $receipt->issued_on->format('d/m/Y') }}</p>
            @if ($receipt->issued_place)
                <p class="receipt-field-value" style="color:#4C5A54; font-size:0.9rem;">{{ $receipt->issued_place }}</p>
            @endif
        </div>
    </div>

    <div class="receipt-grid">
        <div>
            <p class="receipt-field-label">Locador</p>
            <p class="receipt-field-value">{{ $receipt->landlord_name }}</p>
            @if ($receipt->landlord_cpf)
                <p class="receipt-field-value" style="color:#4C5A54; font-size:0.9rem;">CPF {{ $receipt->landlord_cpf }}</p>
            @endif
        </div>
        <div>
            <p class="receipt-field-label">Inquilino</p>
            <p class="receipt-field-value">{{ $receipt->tenant_name }}</p>
            @if ($receipt->tenant_document)
                <p class="receipt-field-value" style="color:#4C5A54; font-size:0.9rem;">{{ strlen(preg_replace('/\D/', '', $receipt->tenant_document)) === 14 ? 'CNPJ' : 'CPF' }} {{ $receipt->tenant_document }}</p>
            @endif
        </div>
        <div>
            <p class="receipt-field-label">Imóvel</p>
            <p class="receipt-field-value">{{ $receipt->property_nickname }}</p>
            <p class="receipt-field-value" style="color:#4C5A54; font-size:0.9rem;">{{ $receipt->property_address }} — {{ $receipt->property_city_state }}</p>
        </div>
        <div>
            <p class="receipt-field-label">Competência</p>
            <p class="receipt-field-value">{{ $receipt->period_label }}</p>
            <p class="receipt-field-value" style="color:#4C5A54; font-size:0.9rem;">Recebido em {{ $receipt->received_on->format('d/m/Y') }} · {{ $receipt->payment_method }}</p>
        </div>
    </div>

    <div class="receipt-amount">
        <p class="receipt-field-label">Valor recebido</p>
        <p class="receipt-amount-value">R$ {{ number_format($receipt->amount_cents / 100, 2, ',', '.') }}</p>
        <p class="receipt-amount-words">{{ $receipt->amount_words }}</p>
    </div>

    <p style="color:#12201B; font-size:0.95rem; line-height:1.7;">
        Declaro que recebi de <strong>{{ $receipt->tenant_name }}</strong> o valor acima referente ao aluguel do imóvel
        <strong>{{ $receipt->property_nickname }}</strong>, competência <strong>{{ $receipt->period_label }}</strong>.
    </p>

    <div class="receipt-footer">
        <p>Recibo simples de aluguel. Não substitui documento fiscal nem contrato.</p>
        @if ($receipt->isCancelled())
            <p style="margin-top:8px; color:#B23A2E;">Cancelado em {{ $receipt->cancelled_at?->format('d/m/Y H:i') }}. Motivo: {{ $receipt->cancel_reason }}</p>
        @endif
    </div>
</div>
