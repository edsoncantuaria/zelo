@extends('layouts.app')

@section('content')
@php
    $plans = [
        'pilot' => [
            'name' => 'Piloto',
            'price' => 'Sob consulta',
            'desc' => 'Para quem quer organizar os aluguéis com acompanhamento direto do Edson.',
            'items' => [
                'Cadastro de imóveis e contratos',
                'Quadro mensal com status de pagamento',
                'Recibos em PDF com número sequencial',
                'Exportação CSV e backup JSON',
                'Ajustes combinados no piloto',
            ],
            'cta' => 'Falar sobre o piloto',
            'url' => 'https://edsondev.com.br',
        ],
        'source' => [
            'name' => 'Código-fonte',
            'price' => 'Sob consulta',
            'desc' => 'Para quem quer rodar por conta própria ou adaptar o Zelo ao seu fluxo.',
            'items' => [
                'Código completo (Laravel + SQLite)',
                'Instruções de instalação e testes',
                'Sem mensalidade obrigatória',
                'Você controla seus dados no seu ambiente',
                'Licença MIT',
            ],
            'cta' => 'Conversar com o Edson',
            'url' => 'https://edsondev.com.br',
        ],
    ];
@endphp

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
                    <a class="btn btn-secondary" href="{{ url('/entrar') }}">Ver a demonstração</a>
                @endauth
                <a class="btn btn-ghost" href="https://edsondev.com.br" rel="noopener">Falar com o Edson</a>
            </div>
            <p class="landing-note">Feito para locador pessoa física. Simples, direto, sem burocracia de imobiliária.</p>

            <div class="stats-row" aria-label="Números reais do projeto">
                <div class="stat">
                    <p class="stat-value"><span data-counter="60">60</span></p>
                    <p class="stat-label">testes automatizados</p>
                </div>
                <div class="stat">
                    <p class="stat-value"><span data-counter="12">12</span></p>
                    <p class="stat-label">validações de negócio cobertas</p>
                </div>
                <div class="stat">
                    <p class="stat-value"><span data-counter="3">3</span></p>
                    <p class="stat-label">imóveis na demonstração</p>
                </div>
            </div>
        </div>

        <div class="wall" aria-label="Demonstração interativa do quadro de chaves" data-swing-wall>
            <p class="wall-title">Quadro do mês — exemplo interativo</p>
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

<section class="section reveal" id="problema">
    <div class="container-page">
        <p class="eyebrow">O problema</p>
        <h2 class="section-title">Aluguel pequeno ainda dá trabalho.</h2>
        <p class="section-lead">Quem tem poucos imóveis costuma controlar tudo em planilha, mensagem ou memória. Funciona até esquecer um vencimento, perder um recibo ou não saber quem já pagou.</p>
        <div class="cols-3">
            <div class="feature">
                <h3 class="feature-title">Vencimento espalhado</h3>
                <p class="feature-text">Cada imóvel com um dia, um valor e um inquilino. Sem visão única, o atraso passa batido.</p>
            </div>
            <div class="feature">
                <h3 class="feature-title">Recibo na hora errada</h3>
                <p class="feature-text">Quando o pagamento cai, falta um recibo pronto, com valor certo e número organizado.</p>
            </div>
            <div class="feature">
                <h3 class="feature-title">Histórico difícil de provar</h3>
                <p class="feature-text">Saber o que foi recebido, quando e de quem vira uma caça a mensagens antigas.</p>
            </div>
        </div>
    </div>
</section>

<section class="section reveal" id="solucao">
    <div class="container-page">
        <p class="eyebrow">A solução</p>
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

<section class="section reveal" id="recursos">
    <div class="container-page">
        <p class="eyebrow">Recursos com prova</p>
        <h2 class="section-title">O que você vê na tela.</h2>
        <p class="section-lead">Telas reais do produto, com dados de demonstração. Sem maquete inventada.</p>
        <div class="proof-grid">
            <article class="proof-card">
                <img src="/screenshots/quadro-light.png" alt="Quadro do mês mostrando etiquetas de imóveis com status aguardando, atrasado e recebido" width="1440" height="900" loading="lazy">
                <div class="proof-card-body">
                    <h3 class="proof-card-title">Quadro do mês</h3>
                    <p class="proof-card-text">Status por contrato, resumo financeiro e navegação por mês.</p>
                </div>
            </article>
            <article class="proof-card">
                <img src="/screenshots/recibos-light.png" alt="Lista de recibos emitidos com número, inquilino e valor" width="1440" height="900" loading="lazy">
                <div class="proof-card-body">
                    <h3 class="proof-card-title">Recibos emitidos</h3>
                    <p class="proof-card-text">Numeração sequencial, PDF e link público assinado por 30 dias.</p>
                </div>
            </article>
            <article class="proof-card">
                <img src="/screenshots/imoveis-light.png" alt="Lista de imóveis cadastrados com contratos" width="1440" height="900" loading="lazy">
                <div class="proof-card-body">
                    <h3 class="proof-card-title">Imóveis e contratos</h3>
                    <p class="proof-card-text">Cadastro simples do imóvel e do contrato, com CPF/CNPJ do inquilino.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section reveal" id="limites">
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

<section class="section reveal" id="planos">
    <div class="container-page">
        <p class="eyebrow">Planos</p>
        <h2 class="section-title">Comece pelo jeito mais simples.</h2>
        <p class="section-lead">O Zelo está em fase de piloto. Valores e formato são combinados caso a caso, sem preço inventado na página.</p>
        <div class="plans-grid">
            @foreach ($plans as $plan)
                <article class="plan-card">
                    <h3 class="plan-name">{{ $plan['name'] }}</h3>
                    <p class="plan-desc">{{ $plan['desc'] }}</p>
                    <p style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 600; margin-bottom: 16px; letter-spacing: -0.02em;">{{ $plan['price'] }}</p>
                    <ul class="plan-list">
                        @foreach ($plan['items'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                    <a class="btn btn-secondary" href="{{ $plan['url'] }}" rel="noopener">{{ $plan['cta'] }}</a>
                </article>
            @endforeach
        </div>
        <p class="plan-note">Configuração dos planos: <code>site/config/plans.json</code>. Sem cobrança automática e sem promessa de preço fechado nesta página.</p>
    </div>
</section>

<section class="section reveal" id="faq">
    <div class="container-page">
        <p class="eyebrow">Perguntas frequentes</p>
        <h2 class="section-title">Respostas diretas.</h2>
        <div class="faq-list" style="margin-top: 20px;">
            <details class="faq-item">
                <summary class="faq-q">O Zelo recebe Pix ou boleto? <span class="faq-chevron" aria-hidden="true">▾</span></summary>
                <div class="faq-a">Não. Você marca o recebimento manualmente quando o pagamento cair. O Zelo não integra com banco nem confirma Pix.</div>
            </details>
            <details class="faq-item">
                <summary class="faq-q">Para quem o Zelo foi feito? <span class="faq-chevron" aria-hidden="true">▾</span></summary>
                <div class="faq-a">Para locador pessoa física com poucos imóveis (de 1 a 10), que quer controle simples de recebimento e recibo.</div>
            </details>
            <details class="faq-item">
                <summary class="faq-q">O recibo tem valor por extenso e PDF? <span class="faq-chevron" aria-hidden="true">▾</span></summary>
                <div class="faq-a">Sim. O recibo é numerado por locador (ZL-000001), traz valor por extenso, pode ser baixado em PDF e também compartilhado por link assinado com validade de 30 dias.</div>
            </details>
            <details class="faq-item">
                <summary class="faq-q">O Zelo calcula multa, juros ou reajuste? <span class="faq-chevron" aria-hidden="true">▾</span></summary>
                <div class="faq-a">Não. Ele não calcula multa, juros, IPCA ou IGPM. Quando houver reajuste, você informa o novo valor do aluguel.</div>
            </details>
            <details class="faq-item">
                <summary class="faq-q">Meus dados ficam onde? <span class="faq-chevron" aria-hidden="true">▾</span></summary>
                <div class="faq-a">Na instalação padrão, em um banco SQLite local. Você pode exportar CSV e backup JSON a qualquer momento. Não use dados reais na demonstração pública.</div>
            </details>
        </div>
    </div>
</section>

<section class="section reveal">
    <div class="container-page">
        <div class="cta-band">
            <div>
                <h2 class="section-title" style="margin-bottom:8px;">Pronto para organizar o próximo mês?</h2>
                <p class="muted">Crie sua conta e cadastre o primeiro imóvel. Ou fale com o Edson para combinar um piloto.</p>
            </div>
            <div class="landing-actions" style="margin-top:0;">
                @guest
                    <a class="btn btn-primary" href="{{ route('register') }}">Criar minha conta</a>
                @else
                    <a class="btn btn-primary" href="{{ route('dashboard') }}">Abrir meu quadro</a>
                @endguest
                <a class="btn btn-secondary" href="https://edsondev.com.br" rel="noopener">Falar com o Edson</a>
            </div>
        </div>
    </div>
</section>

<footer class="public-footer no-print" style="border-top: 1px solid var(--hairline);">
    <div class="container-page public-footer-inner" style="align-items:flex-start;">
        <div>
            <p style="font-weight:500; color:var(--ink); margin-bottom:4px;">Zelo</p>
            <p>Controle de aluguéis para locadores pessoa física.</p>
            <p class="small" style="margin-top:8px;">Feito por <a href="https://edsondev.com.br" rel="noopener" style="text-decoration:underline; text-underline-offset:3px;">Edson Cantuaria</a>.</p>
        </div>
        <div class="footer-links" style="flex-direction:column; align-items:flex-start; gap:6px;">
            <a href="{{ route('home') }}#limites">O que o Zelo não faz</a>
            <a href="{{ route('home') }}#faq">Perguntas frequentes</a>
            <a href="https://github.com/edsoncantuaria/zelo/blob/main/LICENSE" rel="noopener">Licença (MIT)</a>
            <a href="https://github.com/edsoncantuaria/zelo/blob/main/LEGAL.md" rel="noopener">Termos e privacidade</a>
        </div>
    </div>
</footer>
@endsection
