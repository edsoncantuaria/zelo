<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#EEF1EE">
    <meta name="description" content="{{ $description ?? 'Zelo: controle de aluguéis para locadores pessoa física. Marque o recebido e emita recibos em PDF.' }}">
    <meta property="og:title" content="{{ $title ?? config('app.name') }}">
    <meta property="og:description" content="{{ $description ?? 'Controle seus aluguéis, marque o recebido e emita recibos em PDF.' }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ url('/og.png') }}">
    <meta property="og:locale" content="pt_BR">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="/favicon.ico" sizes="32x32">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/manifest.webmanifest">
    <title>{{ isset($title) ? $title.' — '.config('app.name') : config('app.name').' — Controle de aluguéis' }}</title>
    <script nonce="{{ app()->bound('csp_nonce') ? app('csp_nonce') : '' }}">
        (function () {
            try {
                var stored = localStorage.getItem('zelo-theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var theme = stored === 'dark' || stored === 'light' ? stored : (prefersDark ? 'dark' : 'light');
                document.documentElement.dataset.theme = theme;
                var meta = document.querySelector('meta[name="theme-color"]');
                if (meta) meta.setAttribute('content', theme === 'dark' ? '#0F1A16' : '#EEF1EE');
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $user = auth()->user();
    $isApp = $user && request()->routeIs('dashboard', 'properties.*', 'contracts.*', 'receipts.index', 'receipts.show', 'account.*', 'onboarding', 'export.*');
    $currentMonth = now('America/Sao_Paulo')->format('Y-m');
@endphp
<body x-data>
    <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>

    <header class="topbar no-print">
        <div class="topbar-inner">
            <a href="{{ $user ? route('dashboard') : route('home') }}" class="brand" aria-label="Zelo, página inicial">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 4h12l-2 4h-8L10 4Z" fill="currentColor" opacity=".25"/>
                        <path d="M13 8h6v4.5a3 3 0 1 1-2 0V10h-2v2.5a3 3 0 1 1-2 0V8Z" fill="currentColor"/>
                        <rect x="4.5" y="14.5" width="23" height="13" rx="3" stroke="currentColor" stroke-width="1.5"/>
                        <circle cx="10" cy="21" r="2" stroke="currentColor" stroke-width="1.2"/>
                        <path d="M18 18h5M18 21h4M18 24h3" stroke="currentColor" stroke-width="1.1" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="brand-name">Zelo</span>
            </a>

            <div class="topbar-nav">
                @auth
                    <a class="nav-pill" href="{{ route('dashboard', ['mes' => $currentMonth]) }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>Quadro</a>
                    <a class="nav-pill" href="{{ route('properties.index') }}" @if(request()->routeIs('properties.*') || request()->routeIs('contracts.*')) aria-current="page" @endif>Imóveis</a>
                    <a class="nav-pill" href="{{ route('receipts.index') }}" @if(request()->routeIs('receipts.index') || request()->routeIs('receipts.show')) aria-current="page" @endif>Recibos</a>
                    <a class="nav-pill" href="{{ route('account.show') }}" @if(request()->routeIs('account.*')) aria-current="page" @endif>Conta</a>
                @endauth

                <button type="button" class="btn btn-ghost btn-sm" aria-label="Alternar tema" @click="$store.theme.toggle()" :aria-label="$store.theme.label()" :title="$store.theme.label()">
                    <svg x-show="$store.theme.value !== 'dark'" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg x-show="$store.theme.value === 'dark'" x-cloak width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </button>

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Sair</button>
                    </form>
                @else
                    @unless(request()->routeIs('login'))
                        <a class="btn btn-secondary btn-sm" href="{{ route('login') }}">Entrar</a>
                    @endunless
                    @unless(request()->routeIs('register'))
                        <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Criar conta</a>
                    @endunless
                @endauth
            </div>
        </div>
    </header>

    <main id="conteudo" tabindex="-1">
        @if (session('status'))
            <div class="container-page" style="margin-top:16px;">
                <div class="alert alert-success" role="status" aria-live="polite">{{ session('status') }}</div>
            </div>
        @endif
        @if ($errors->any() && !isset($hideGlobalErrors))
            <div class="container-page" style="margin-top:16px;">
                <div class="alert alert-error" role="alert" aria-live="assertive">
                    <p style="font-weight:500; margin-bottom:4px;">Revise os campos abaixo.</p>
                    <ul style="padding-left:18px; list-style:disc;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{ $slot ?? '' }}
        @yield('content')
    </main>

    @unless(request()->routeIs('home'))
    <footer class="public-footer no-print">
        <div class="container-page public-footer-inner">
            <p>Zelo — controle de aluguéis para locadores pessoa física.</p>
            <div class="footer-links">
                <span>Sem boleto, sem Pix automático, sem cobrança bancária.</span>
            </div>
        </div>
    </footer>
    @endunless

    <div x-data="confirmDialog()"
         @zelo-confirm.window="openDialog($event.detail)"
         @keydown.escape.window="if (open) closeDialog()">
        <dialog class="modal-native" x-ref="dialog" @cancel="onCancel($event)" aria-labelledby="confirm-title">
            <div class="modal-backdrop" @click.self="closeDialog()">
                <div class="modal" role="alertdialog" aria-modal="true" aria-labelledby="confirm-title" aria-describedby="confirm-message">
                    <h2 class="modal-title" id="confirm-title" x-text="title"></h2>
                    <p class="modal-body" id="confirm-message" x-text="message"></p>
                    <form :action="action" method="POST">
                        @csrf
                        <template x-if="method !== 'POST'">
                            <input type="hidden" name="_method" :value="method">
                        </template>
                        <template x-for="(value, key) in fields" :key="key">
                            <input type="hidden" :name="key" :value="value">
                        </template>
                        <div class="modal-actions">
                            <button type="button" class="btn btn-secondary" @click="closeDialog()" x-text="cancelLabel"></button>
                            <button type="submit" class="btn" :class="danger ? 'btn-danger' : 'btn-primary'" data-autofocus x-text="confirmLabel"></button>
                        </div>
                    </form>
                </div>
            </div>
        </dialog>
    </div>

    <div x-data="receiveDialog()"
         @zelo-receive.window="openReceive($event.detail)"
         @keydown.escape.window="if (open) closeDialog()">
        <dialog class="modal-native" x-ref="dialog" @cancel="onCancel($event)">
            <div class="modal-backdrop" @click.self="closeDialog()">
                <div class="modal" aria-labelledby="receive-title">
                    <h2 class="modal-title" id="receive-title" x-text="label"></h2>
                    <p class="modal-body">Informe a data e a forma do recebimento.</p>
                    <form :action="action" method="POST">
                        @csrf
                        <div class="field">
                            <label class="field-label" for="receive-date">Data do recebimento</label>
                            <input class="input" id="receive-date" name="received_at" type="date" required x-ref="receivedAt" x-model="receivedAt">
                        </div>
                        <div class="field">
                            <label class="field-label" for="receive-method">Forma</label>
                            <select class="select" id="receive-method" name="payment_method" x-model="paymentMethod">
                                <option value="pix">Pix</option>
                                <option value="dinheiro">Dinheiro</option>
                                <option value="transferencia">Transferência</option>
                                <option value="outro">Outro</option>
                            </select>
                        </div>
                        <div class="modal-actions">
                            <button type="button" class="btn btn-secondary" @click="closeDialog()">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Confirmar recebimento</button>
                        </div>
                    </form>
                </div>
            </div>
        </dialog>
    </div>

    <div x-data="adjustDialog()"
         @zelo-adjust.window="openAdjust($event.detail)"
         @keydown.escape.window="if (open) closeDialog()">
        <dialog class="modal-native" x-ref="dialog" @cancel="onCancel($event)">
            <div class="modal-backdrop" @click.self="closeDialog()">
                <div class="modal" aria-labelledby="adjust-title">
                    <h2 class="modal-title" id="adjust-title" x-text="label"></h2>
                    <p class="modal-body">O novo valor vale para esta competência. Você pode aplicar também às próximas não recebidas.</p>
                    <form :action="action" method="POST">
                        @csrf
                        <div class="field">
                            <label class="field-label" for="adjust-amount">Novo valor</label>
                            <input class="input" id="adjust-amount" name="amount_brl" type="text" inputmode="numeric" required x-ref="amountBrl" x-model="amountBrl" @input="onAmountInput($event)" placeholder="R$ 0,00">
                        </div>
                        <div class="field">
                            <label style="display:flex; gap:10px; align-items:flex-start; min-height:44px;">
                                <input type="checkbox" name="apply_forward" value="1" x-model="applyForward" style="margin-top:4px; width:18px; height:18px;">
                                <span>Aplicar este valor desta competência em diante (não recebidas)</span>
                            </label>
                        </div>
                        <div class="modal-actions">
                            <button type="button" class="btn btn-secondary" @click="closeDialog()">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Salvar valor</button>
                        </div>
                    </form>
                </div>
            </div>
        </dialog>
    </div>
</body>
</html>
