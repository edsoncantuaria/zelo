@extends('layouts.app')

@section('content')
<div class="auth-shell">
    <div class="auth-card panel">
        <div class="panel-body">
            <div class="auth-header">
                <p class="eyebrow">Acesso</p>
                <h1 class="auth-title">Definir nova senha</h1>
                <p class="auth-sub">Escolha uma senha nova para sua conta.</p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="field">
                    <label class="field-label" for="email">E-mail</label>
                    <input class="input" id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email') <span class="field-error" id="email-error" role="alert">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label class="field-label" for="password">Nova senha</label>
                    <input class="input" id="password" name="password" type="password" required autocomplete="new-password" autofocus @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    <span class="field-hint">Mínimo de 10 caracteres.</span>
                    @error('password') <span class="field-error" id="password-error" role="alert">{{ $message }}</span> @enderror
                </div>
                <div class="field">
                    <label class="field-label" for="password_confirmation">Confirme a nova senha</label>
                    <input class="input" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Salvar nova senha</button>
            </form>
        </div>
    </div>
</div>
@endsection
