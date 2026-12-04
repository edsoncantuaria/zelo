@extends('layouts.app')
@section('content')
<div class="page-shell"><div class="container-narrow"><div class="panel"><div class="panel-body" style="padding:40px 24px; text-align:center;">
<p class="eyebrow">Erro 500</p>
<h1 class="page-title" style="margin-bottom:10px;">Algo deu errado</h1>
<p class="muted" style="margin-bottom:20px;">Ocorreu um erro interno. Tente novamente em instantes.</p>
<a class="btn btn-primary" href="{{ url('/') }}">Ir para o início</a>
</div></div></div></div>
@endsection
