@extends('layouts.app')
@section('content')
<div class="page-shell"><div class="container-narrow"><div class="panel"><div class="panel-body" style="padding:40px 24px; text-align:center;">
<p class="eyebrow">Erro 419</p>
<h1 class="page-title" style="margin-bottom:10px;">Sessão expirada</h1>
<p class="muted" style="margin-bottom:20px;">Sua sessão expirou por segurança. Atualize a página e tente de novo.</p>
<a class="btn btn-primary" href="{{ url()->previous() }}">Voltar</a>
</div></div></div></div>
@endsection
