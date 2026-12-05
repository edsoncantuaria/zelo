@extends('layouts.app')

@section('content')
<div class="auth-shell">
    <div class="auth-card panel">
        <div class="panel-body">
            <div class="auth-header">
                <p class="eyebrow">Começo</p>
                <h1 class="auth-title">Criar conta</h1>
                <p class="auth-sub">Sua conta é para controlar seus aluguéis e recibos.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf
                <div class="field">
                    <label class="field-label" for="name">Seu nome</label>
                    <input class="input" id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" autofocus maxlength="120" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name') <span class="field-error" id="name-error" role="alert">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label class="field-label" for="email">E-mail</label>
                    <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email') <span class="field-error" id="email-error" role="alert">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label class="field-label" for="password">Senha</label>
                    <input class="input" id="password" name="password" type="password" required autocomplete="new-password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    <span class="field-hint">Mínimo de 10 caracteres.</span>
                    @error('password') <span class="field-error" id="password-error" role="alert">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label class="field-label" for="password_confirmation">Confirme a senha</label>
                    <input class="input" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Criar conta</button>
            </form>

            <p class="auth-footer">Já tem conta? <a href="{{ route('login') }}">Entrar</a></p>
        </div>
    </div>
</div>
@endsection
