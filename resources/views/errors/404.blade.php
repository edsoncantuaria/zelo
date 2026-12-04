@extends('layouts.app')
@section('content')
<div class="page-shell"><div class="container-narrow"><div class="panel"><div class="panel-body" style="padding:40px 24px; text-align:center;">
<p class="eyebrow">Erro 404</p>
<h1 class="page-title" style="margin-bottom:10px;">Página não encontrada</h1>
<p class="muted" style="margin-bottom:20px;">O endereço que você abriu não existe ou foi movido.</p>
<a class="btn btn-primary" href="{{ url('/') }}">Ir para o início</a>
</div></div></div></div>
@endsection
