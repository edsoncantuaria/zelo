@extends('layouts.app')
@section('content')
<div class="page-shell"><div class="container-narrow"><div class="panel"><div class="panel-body" style="padding:40px 24px; text-align:center;">
<p class="eyebrow">Erro 403</p>
<h1 class="page-title" style="margin-bottom:10px;">Acesso não permitido</h1>
<p class="muted" style="margin-bottom:20px;">Você não tem permissão para ver esta página.</p>
<a class="btn btn-primary" href="{{ url('/') }}">Ir para o início</a>
</div></div></div></div>
@endsection
