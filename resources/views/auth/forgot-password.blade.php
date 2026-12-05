@extends('layouts.app')

@section('content')
<div class="auth-shell">
    <div class="auth-card panel">
        <div class="panel-body">
            <div class="auth-header">
                <p class="eyebrow">Acesso</p>
                <h1 class="auth-title">Esqueci minha senha</h1>
                <p class="auth-sub">Informe seu e-mail para receber o link de redefinição.</p>
            </div>

            <form method="POST" action="{{ route('password.email') }}" novalidate>
                @csrf
                <div class="field">
                    <label class="field-label" for="email">E-mail</label>
                    <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email') <span class="field-error" id="email-error" role="alert">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="btn btn-primary btn-block">Enviar link</button>
            </form>

            <p class="auth-footer"><a href="{{ route('login') }}">Voltar para entrar</a></p>
        </div>
    </div>
</div>
@endsection
