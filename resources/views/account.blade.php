@extends('layouts.app')

@section('content')
<div class="page-shell" x-data="{
    deleteOpen: false,
    openDelete() { this.deleteOpen = true; this.$nextTick(() => { const d = this.$refs.deleteDialog; if (d && !d.open) d.showModal(); this.$refs.deletePassword?.focus(); }); },
    closeDelete() { const d = this.$refs.deleteDialog; if (d && d.open) d.close(); this.deleteOpen = false; }
}">
    <div class="container-narrow">
        <div class="page-header">
            <div>
                <p class="eyebrow">Conta</p>
                <h1 class="page-title">Seus dados</h1>
                <p class="page-subtitle">Dados do locador, senha e exportações.</p>
            </div>
        </div>

        <div style="display:grid; gap:20px;">
            <form method="POST" action="{{ route('account.profile') }}" class="panel" novalidate>
                @csrf
                @method('PUT')
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Dados do locador</h2>
                        <p class="muted small">Esses dados aparecem nos recibos.</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="field">
                        <label class="field-label" for="name">Nome</label>
                        <input class="input" id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="120" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                        @error('name') <span class="field-error" id="name-error" role="alert">{{ $message }}</span> @enderror
                    </div>
                    <div class="field-row">
                        <div class="field">
                            <label class="field-label" for="cpf">CPF (opcional)</label>
                            <input class="input" id="cpf" name="cpf" type="text" value="{{ old('cpf', $user->cpf) }}" maxlength="14" inputmode="numeric" oninput="this.value = window.zeloMasks.cpf(this.value)" @error('cpf') aria-invalid="true" aria-describedby="cpf-error" @enderror>
                            @error('cpf') <span class="field-error" id="cpf-error" role="alert">{{ $message }}</span> @enderror
                        </div>
                        <div class="field">
                            <label class="field-label" for="city">Cidade</label>
                            <input class="input" id="city" name="city" type="text" value="{{ old('city', $user->city) }}" maxlength="120" @error('city') aria-invalid="true" aria-describedby="city-error" @enderror>
                            @error('city') <span class="field-error" id="city-error" role="alert">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Salvar dados</button>
                </div>
            </form>

            <form method="POST" action="{{ route('account.password') }}" class="panel" novalidate>
                @csrf
                @method('PUT')
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Alterar senha</h2>
                        <p class="muted small">Use uma senha com pelo menos 10 caracteres.</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="field">
                        <label class="field-label" for="current_password">Senha atual</label>
                        <input class="input" id="current_password" name="current_password" type="password" required autocomplete="current-password" @error('current_password') aria-invalid="true" aria-describedby="current_password-error" @enderror>
                        @error('current_password') <span class="field-error" id="current_password-error" role="alert">{{ $message }}</span> @enderror
                    </div>
                    <div class="field-row">
                        <div class="field">
                            <label class="field-label" for="password">Nova senha</label>
                            <input class="input" id="password" name="password" type="password" required autocomplete="new-password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                            @error('password') <span class="field-error" id="password-error" role="alert">{{ $message }}</span> @enderror
                        </div>
                        <div class="field">
                            <label class="field-label" for="password_confirmation">Confirme a nova senha</label>
                            <input class="input" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Atualizar senha</button>
                </div>
            </form>

            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Exportações</h2>
                        <p class="muted small">Baixe seus dados quando quiser.</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="flex gap-2 flex-wrap">
                        <a class="btn btn-secondary" href="{{ route('export.csv', ['ano' => now('America/Sao_Paulo')->year]) }}">CSV do ano ({{ now('America/Sao_Paulo')->year }})</a>
                        <a class="btn btn-secondary" href="{{ route('export.backup') }}">Backup JSON</a>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Apagar conta</h2>
                        <p class="muted small">Isso remove sua conta e seus dados. Essa ação não pode ser desfeita.</p>
                    </div>
                </div>
                <div class="panel-body">
                    <button type="button" class="btn btn-danger" @click="openDelete()">Apagar minha conta</button>
                </div>
            </div>
        </div>
    </div>

    <dialog class="modal-native" x-ref="deleteDialog" @cancel.prevent="closeDelete()">
        <div class="modal-backdrop" @click.self="closeDelete()">
            <div class="modal" role="alertdialog" aria-modal="true" aria-labelledby="delete-title" aria-describedby="delete-desc">
                <h2 class="modal-title" id="delete-title">Apagar conta</h2>
                <p class="modal-body" id="delete-desc">Sua conta e todos os seus dados serão apagados. Confirme sua senha para continuar.</p>
                <form method="POST" action="{{ route('account.destroy') }}">
                    @csrf
                    @method('DELETE')
                    <div class="field">
                        <label class="field-label" for="delete_password">Senha</label>
                        <input class="input" id="delete_password" name="password" type="password" required autocomplete="current-password" x-ref="deletePassword">
                    </div>
                    <div class="modal-actions">
                        <button type="button" class="btn btn-secondary" @click="closeDelete()">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Apagar conta</button>
                    </div>
                </form>
            </div>
        </div>
    </dialog>
</div>
@endsection
