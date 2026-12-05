@extends('layouts.app')

@section('content')
<div class="auth-shell">
    <div class="auth-card panel">
        <div class="panel-body">
            <div class="auth-header">
                <p class="eyebrow">Acesso</p>
                <h1 class="auth-title">Entrar</h1>
                <p class="auth-sub">Acesse seu quadro de aluguéis.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf
                <div class="field">
                    <label class="field-label" for="email">E-mail</label>
                    <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email') <span class="field-error" id="email-error" role="alert">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label class="field-label" for="password">Senha</label>
                    <input class="input" id="password" name="password" type="password" required autocomplete="current-password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    @error('password') <span class="field-error" id="password-error" role="alert">{{ $message }}</span> @enderror
                </div>
                <div class="field" style="display:flex; align-items:center; gap:10px;">
                    <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember')) style="width:18px; height:18px;">
                    <label for="remember" class="small">Lembrar de mim</label>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Entrar</button>
            </form>

            <p class="auth-footer"><a href="{{ route('password.request') }}">Esqueci minha senha</a></p>
            <p class="auth-footer">Não tem conta? <a href="{{ route('register') }}">Criar conta</a></p>
        </div>
    </div>
</div>
@endsection
