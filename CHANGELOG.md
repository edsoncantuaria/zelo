# Changelog

## 0.3.0 - 2026-12-05

- Landing de venda completa (problema/solução, prova com capturas, limites, planos sob consulta, FAQ, CTAs, SEO/OG/canonical/sitemap/robots) com animação de assinatura (etiquetas de chave), reveal ao rolar e contadores reais; respeita `prefers-reduced-motion`.
- README em EN/PT-BR no padrão de vitrine, com quickstart com saída esperada, tabela "What it validates" ligada a testes e capturas por superfície/tema.
- Script determinístico de capturas (`npm run screenshots`) gerando hero/og/GIF e capturas por superfície/tema.
- Acessibilidade: erros inline com `aria-describedby`/`role="alert"`/`aria-invalid`; e2e com axe (color-contrast ativo) e teste de contraste por estilo calculado.
- Tooling: `composer check` (Pint + PHPStan/Larastan + PHPUnit), CI GitHub Actions, LICENSE, CONTRIBUTING, SECURITY, CODE_OF_CONDUCT, templates de issue/PR, `.env.example` comentado, `docs/decisions.md`.

## 0.2.0 - 2026-12-05

- Inquilino pessoa jurídica: o campo aceita CPF ou CNPJ (validação com dígitos verificadores) e o botão "Buscar CNPJ" preenche o nome e mostra razão social, situação cadastral e cidade (BrasilAPI, dados públicos da Receita Federal; cache de 24 h; se o serviço cair, o preenchimento manual continua valendo). O recibo mostra CPF ou CNPJ conforme o caso.
- Coluna `tenant_cpf` renomeada para `tenant_document` (a 0.1.0 nunca foi publicada); exportação CSV/JSON usa `documento_inquilino`.
- Service worker agora só guarda ativos estáticos; antes servia respostas dinâmicas do cache.

## 0.1.0 - 2026-12-04

- Estrutura inicial do Zelo (Laravel 13, SQLite, Blade, Tailwind 4, Alpine).
- Cadastro de locador, imóveis e contratos.
- Geração de competências mensais por contrato (dia 1–28, sem pró-rata).
- Cálculo de valor por extenso em português.
- Marcação de recebimento e emissão de recibo (`ZL-000001` por locador).
- PDF do recibo, visualização pública por link assinado (30 dias) e cancelamento.
- Exportação CSV/JSON e ações de conta (senha, exclusão).
- Autenticação completa (registro, login, recuperação, senha, exclusão).
- PWA básico, cabeçalhos de segurança e rate limit configurável.
- Testes PHPUnit, Playwright+axe, Pint e Larastan.
