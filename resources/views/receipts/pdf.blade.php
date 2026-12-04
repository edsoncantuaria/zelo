<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Recibo {{ $receipt->number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #12201B; margin: 28px; }
        h1 { font-size: 24px; margin: 0 0 4px 0; }
        .muted { color: #4C5A54; }
        .small { font-size: 10px; }
        .label { font-size: 9px; text-transform: uppercase; letter-spacing: 1px; color: #4C5A54; margin-bottom: 2px; }
        .value { font-size: 12px; margin-bottom: 10px; }
        .box { border: 1px solid #D5DCD6; padding: 18px; }
        .row { width: 100%; border-collapse: collapse; }
        .row td { vertical-align: top; padding: 6px 8px 6px 0; width: 50%; }
        .amount { border-top: 1px solid #D5DCD6; border-bottom: 1px solid #D5DCD6; padding: 14px 0; margin: 14px 0; }
        .amount-value { font-size: 22px; font-weight: bold; }
        .footer { margin-top: 22px; font-size: 10px; color: #4C5A54; line-height: 1.6; }
        .cancelled { display: inline-block; padding: 4px 10px; border: 2px solid #B23A2E; color: #B23A2E; font-weight: bold; font-size: 11px; margin-bottom: 10px; }
        .header { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .header td { vertical-align: top; }
    </style>
</head>
<body>
    <div class="box">
        @if ($receipt->isCancelled())
            <div class="cancelled">CANCELADO</div>
        @endif

        <table class="header">
            <tr>
                <td>
                    <div class="label">Recibo de aluguel</div>
                    <h1>Recibo</h1>
                    <div class="muted">Número {{ $receipt->number }}</div>
                </td>
                <td style="text-align:right;">
                    <div class="label">Emissão</div>
                    <div class="value">{{ $receipt->issued_on->format('d/m/Y') }}</div>
                    @if ($receipt->issued_place)
                        <div class="muted small">{{ $receipt->issued_place }}</div>
                    @endif
                </td>
            </tr>
        </table>

        <table class="row">
            <tr>
                <td>
                    <div class="label">Locador</div>
                    <div class="value">{{ $receipt->landlord_name }}@if($receipt->landlord_cpf)<br><span class="muted small">CPF {{ $receipt->landlord_cpf }}</span>@endif</div>
                </td>
                <td>
                    <div class="label">Inquilino</div>
                    <div class="value">{{ $receipt->tenant_name }}@if($receipt->tenant_document)<br><span class="muted small">{{ strlen(preg_replace('/\D/', '', $receipt->tenant_document)) === 14 ? 'CNPJ' : 'CPF' }} {{ $receipt->tenant_document }}</span>@endif</div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="label">Imóvel</div>
                    <div class="value">{{ $receipt->property_nickname }}<br><span class="muted small">{{ $receipt->property_address }} — {{ $receipt->property_city_state }}</span></div>
                </td>
                <td>
                    <div class="label">Competência</div>
                    <div class="value">{{ $receipt->period_label }}<br><span class="muted small">Recebido em {{ $receipt->received_on->format('d/m/Y') }} · {{ $receipt->payment_method }}</span></div>
                </td>
            </tr>
        </table>

        <div class="amount">
            <div class="label">Valor recebido</div>
            <div class="amount-value">R$ {{ number_format($receipt->amount_cents / 100, 2, ',', '.') }}</div>
            <div class="muted" style="margin-top:4px;">{{ $receipt->amount_words }}</div>
        </div>

        <p>Declaro que recebi de <strong>{{ $receipt->tenant_name }}</strong> o valor acima referente ao aluguel do imóvel <strong>{{ $receipt->property_nickname }}</strong>, competência <strong>{{ $receipt->period_label }}</strong>.</p>

        <div class="footer">
            <p>Recibo simples de aluguel. Não substitui documento fiscal nem contrato.</p>
            @if ($receipt->isCancelled())
                <p style="color:#B23A2E;">Cancelado em {{ $receipt->cancelled_at?->format('d/m/Y H:i') }}. Motivo: {{ $receipt->cancel_reason }}</p>
            @endif
        </div>
    </div>
</body>
</html>
