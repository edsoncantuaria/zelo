@extends('layouts.app')

@section('content')
<div class="page-shell">
    <div class="container-page">
        <div class="page-header no-print">
            <div>
                <p class="eyebrow">Recibo</p>
                <h1 class="page-title">{{ $receipt->number }}</h1>
                <p class="page-subtitle">Visualização pública do recibo. Este link expira em 30 dias.</p>
            </div>
            <div class="flex gap-2 flex-wrap">
                <button type="button" class="btn btn-secondary" @click="window.print()">Imprimir</button>
            </div>
        </div>

        @include('receipts._paper', ['receipt' => $receipt])
    </div>
</div>
@endsection
