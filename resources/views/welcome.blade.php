@extends('layouts.app')

@section('content')
<div class="landing-hero">
    <div class="container-page landing-hero-grid">
        <div>
            <p class="eyebrow">Para quem aluga de 1 a 10 imóveis</p>
            <h1 class="landing-title">Cada aluguel no seu lugar.</h1>
            <p class="landing-lead">O Zelo organiza seus imóveis, mostra o que venceu e o que foi recebido, e emite o recibo em PDF quando o pagamento cair.</p>
            <div class="landing-actions">
                @auth
                    <a class="btn btn-primary" href="{{ route('dashboard') }}">Abrir meu quadro</a>
                @else
                    <a class="btn btn-primary" href="{{ route('register') }}">Começar agora</a>
                    <a class="btn btn-secondary" href="{{ route('login') }}">Já tenho conta</a>
                @endauth
            </div>
            <p class="landing-note">Feito para locador pessoa física. Simples, direto, sem burocracia de imobiliária.</p>
        </div>

        <div class="wall" aria-label="Exemplo ilustrativo do quadro de chaves">
            <p class="wall-title">Quadro do mês — exemplo</p>
            <div class="wall-grid" x-data="{ tags: { a: 'pending', b: 'paid', c: 'late', d: 'pending' } }">
                <button type="button" class="wall-tag" style="text-align:left; cursor:pointer;" @click="tags.a = tags.a === 'paid' ? 'pending' : 'paid'" :aria-pressed="tags.a === 'paid'">
                    <p class="wall-tag-name">Casa do Cedro</p>
                    <p class="muted small">Vence dia 10</p>
                    <p class="wall-tag-value">R$ 1.800,00</p>
                    <span class="stamp" :class="tags.a === 'paid' ? 'stamp-paid' : (tags.a === 'late' ? 'stamp-late' : 'stamp-pending')">
                        <span class="stamp-dot" aria-hidden="true"></span>
                        <span x-text="tags.a === 'paid' ? 'Recebido' : (tags.a === 'late' ? 'Atrasado' : 'Aguardando')"></span>
                    </span>
                </button>
                <button type="button" class="wall-tag" style="text-align:left; cursor:pointer;" @click="tags.b = tags.b === 'paid' ? 'pending' : 'paid'" :aria-pressed="tags.b === 'paid'">
                    <p class="wall-tag-name">Apto. 302</p>
                    <p class="muted small">Vence dia 5</p>
                    <p class="wall-tag-value">R$ 2.400,00</p>
                    <span class="stamp" :class="tags.b === 'paid' ? 'stamp-paid' : (tags.b === 'late' ? 'stamp-late' : 'stamp-pending')">
                        <span class="stamp-dot" aria-hidden="true"></span>
                        <span x-text="tags.b === 'paid' ? 'Recebido' : (tags.b === 'late' ? 'Atrasado' : 'Aguardando')"></span>
                    </span>
                </button>
                <button type="button" class="wall-tag" style="text-align:left; cursor:pointer;" @click="tags.c = tags.c === 'paid' ? 'late' : 'paid'" :aria-pressed="tags.c === 'paid'">
                    <p class="wall-tag-name">Loja da Praça</p>
                    <p class="muted small">Venceu dia 15</p>
                    <p class="wall-tag-value">R$ 1.500,00</p>
                    <span class="stamp" :class="tags.c === 'paid' ? 'stamp-paid' : (tags.c === 'late' ? 'stamp-late' : 'stamp-pending')">
                        <span class="stamp-dot" aria-hidden="true"></span>
                        <span x-text="tags.c === 'paid' ? 'Recebido' : (tags.c === 'late' ? 'Atrasado' : 'Aguardando')"></span>
                    </span>
                </button>
                <button type="button" class="wall-tag" style="text-align:left; cursor:pointer;" @click="tags.d = tags.d === 'paid' ? 'pending' : 'paid'" :aria-pressed="tags.d === 'paid'">
                    <p class="wall-tag-name">Kitnet 1</p>
                    <p class="muted small">Vence dia 20</p>
                    <p class="wall-tag-value">R$ 950,00</p>
                    <span class="stamp" :class="tags.d === 'paid' ? 'stamp-paid' : (tags.d === 'late' ? 'stamp-late' : 'stamp-pending')">
                        <span class="stamp-dot" aria-hidden="true"></span>
                        <span x-text="tags.d === 'paid' ? 'Recebido' : (tags.d === 'late' ? 'Atrasado' : 'Aguardando')"></span>
                    </span>
                </button>
            </div>
            <p class="muted small" style="margin-top:14px;">Toque em uma etiqueta para ver o estado mudar. É só uma demonstração.</p>
        </div>
    </div>
</div>

<section class="section">
    <div class="container-page">
        <p class="eyebrow">Como funciona</p>
        <h2 class="section-title">O essencial, sem excesso.</h2>
        <p class="section-lead">Você cadastra o imóvel e o contrato. O Zelo monta o quadro do mês e deixa o recibo pronto quando o aluguel é recebido.</p>
        <div class="cols-3">
            <div class="feature">
                <h3 class="feature-title">Quadro do mês</h3>
                <p class="feature-text">Veja cada contrato como uma etiqueta: aguardando, atrasado ou recebido. O resumo do mês fica logo acima.</p>
            </div>
            <div class="feature">
                <h3 class="feature-title">Recibo em PDF</h3>
                <p class="feature-text">Marcou como recebido, emitiu o recibo. O valor por extenso entra automático e você pode baixar o PDF ou copiar um link.</p>
            </div>
            <div class="feature">
                <h3 class="feature-title">Histórico organizado</h3>
                <p class="feature-text">Competências mês a mês, com ajuste de valor quando o aluguel muda e aviso no mês de aniversário do contrato.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-page">
        <p class="eyebrow">Com clareza</p>
        <h2 class="section-title">O que o Zelo não faz</h2>
        <p class="section-lead">Isso fica de fora de propósito. O Zelo é um controle simples de recebimento e recibo.</p>
        <div class="not-list">
            <div class="not-item"><span class="not-x" aria-hidden="true">×</span><span>Não gera boleto nem cobrança bancária.</span></div>
            <div class="not-item"><span class="not-x" aria-hidden="true">×</span><span>Não recebe Pix nem confirma pagamento automaticamente.</span></div>
            <div class="not-item"><span class="not-x" aria-hidden="true">×</span><span>Não calcula multa, juros, IPCA ou IGPM.</span></div>
            <div class="not-item"><span class="not-x" aria-hidden="true">×</span><span>Não faz contrato de locação nem garantia locatícia.</span></div>
            <div class="not-item"><span class="not-x" aria-hidden="true">×</span><span>Não calcula imposto de renda nem carnê-leão.</span></div>
            <div class="not-item"><span class="not-x" aria-hidden="true">×</span><span>Não é sistema de imobiliária nem integração bancária.</span></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container-page" style="display:flex; align-items:center; justify-content:space-between; gap:20px; flex-wrap:wrap;">
        <div>
            <h2 class="section-title" style="margin-bottom:8px;">Pronto para organizar o próximo mês?</h2>
            <p class="muted">Crie sua conta e cadastre o primeiro imóvel.</p>
        </div>
        @guest
            <a class="btn btn-primary" href="{{ route('register') }}">Criar minha conta</a>
        @endguest
    </div>
</section>
@endsection
