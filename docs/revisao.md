# Revisão — Zelo (rodada de padronização e acabamento comercial)

Data: 2026-05-06  
Repositório: `/home/edson/Storage/Projetos/zelo` (grupo B)  
Referências lidas: `/home/edson/Storage/Projetos/_padrao/PADRAO-VITRINE.md`, `python3 /home/edson/Storage/Projetos/_padrao/auditar.py`, `/home/edson/Storage/Projetos/_padrao/ref/laravel__laravel/` (composer/phpunit/env/AGENTS/tree/tests), referência de estrutura `thor` (README/CI/CONTRIBUTING/SECURITY apenas para anatomia; não usei git no thor).

## Rubrica (0–10)

| Critério | Nota | Evidência |
|---|---:|---|
| Produto utilizável de ponta a ponta | 2.0 | Fluxos reais cobertos por PHPUnit + E2E (login, quadro, marcar recebido, imóvel/contrato, recibo, recuperação de senha). `composer check` verde. |
| UI/UX conferida em captura em todos os estados e tamanhos | 1.7 | Capturas geradas por script em 1440/390, claro/escuro para landing/quadro/imóveis/recibos/login. E2E verifica overflow 360/768/1440 e modais. **Não fiz inspeção visual humana dos PNGs** (limitação do agente). |
| Validações e testes (positivos, negativos, borda) | 1.8 | CPF/CNPJ, vencimento 1–28, valor > 0, datas, duplicidade de recibo, valor por extenso, URL assinada, autorização, auth e headers cobertos por testes. Mensagens inline acessíveis (`aria-describedby`/`role="alert"`/`aria-invalid`) nos formulários principais. |
| README + capturas + GIF no padrão | 1.8 | `README.md` (EN curto) + `README.pt-BR.md` (completo) com switcher, badges factuais, callout, GIF, quickstart com saída esperada, What it validates (tabela com links para testes), screenshots, how to test. `docs/assets/preview.gif` (292 KB), `docs/screenshots/hero.webp`, `og.png` 1280x640. |
| Código limpo e gates (`check` verde, CI escrito) | 1.0 | `composer check` = Pint + PHPStan/Larastan nível 5 + PHPUnit. CI (`.github/workflows/ci.yml`) roda o mesmo `composer check`. `npm run build` ok. Scripts npm para format/lint/screenshots/test:e2e. LICENSE/CONTRIBUTING/SECURITY/CODE_OF_CONDUCT/templates presentes. |
| Landing única com animação com função e teste | 1.0 | Landing de venda (problema→solução, prova, limites, planos sob consulta, FAQ, CTAs, SEO/OG/canonical/sitemap/robots). Assinatura: etiquetas de chave com balanço (swing-in) ao entrar na viewport + quadro interativo; contadores com números reais; reveal ao rolar. `prefers-reduced-motion` respeitado (JS não anima; CSS reduz). E2E verifica reduced-motion, animação, contraste calculado, overflow, links internos e meta/OG/canonical. |
| **Total** | **9.3** | Penalidades possíveis: inspeção visual humana das capturas ainda pendente (-0 a -0,5 conforme revisão). |

## Comandos executados (reais)

```bash
python3 /home/edson/Storage/Projetos/_padrao/auditar.py
systemd-run --user --scope -p MemoryMax=2G -p MemorySwapMax=0 composer check
systemd-run --user --scope -p MemoryMax=2G -p MemorySwapMax=0 npm run build
systemd-run --user --scope -p MemoryMax=2G -p MemorySwapMax=0 node scripts/screenshots.mjs
systemd-run --user --scope -p MemoryMax=2G -p MemorySwapMax=0 npx playwright test
systemd-run --user --scope -p MemoryMax=2G -p MemorySwapMax=0 composer check   # final
systemd-run --user --scope -p MemoryMax=2G -p MemorySwapMax=0 npx playwright test  # final
systemd-run --user --scope -p MemoryMax=2G -p MemorySwapMax=0 node scripts/screenshots.mjs  # final
python3 /home/edson/Storage/Projetos/_padrao/auditar.py  # final
```

## Resultados

- `composer check` (final): Pint OK, PHPStan OK (0 errors), PHPUnit OK — **51 tests, 150 assertions**.
- `npm run build` (final): OK (vite build).
- Playwright (final): **9 passed** (54.1s). Inclui landing responsiva/acessível (axe com color-contrast ativo + contraste por estilo calculado), overflow 360/768/1440, reduced-motion (sem animação) e sem reduced-motion (assinatura anima), links internos resolvem, meta/OG/canonical presentes.
- Capturas/GIF (final): `docs/screenshots/hero.png`, `hero.webp`, `og.png` (1280x640), landing/quadro/imóveis/recibos/login em claro/escuro/mobile; `docs/assets/preview.gif` (0.28 MB).
- Auditoria final (`auditar.py`): **0 faltas** para `zelo` (README.pt-BR, switcher, quickstart+saída, what-it-validates, how-to-test, preview.gif, hero, LICENSE, CONTRIBUTING, SECURITY, CODE_OF_CONDUCT, CI, templates, check, landing animada = OK).

## O que não foi testado

- Inspeção visual humana dos PNGs/GIF (o agente não enxerga imagens; os arquivos foram gerados e listados).
- Navegação manual em navegador real fora do Playwright.
- Consulta CNPJ real na BrasilAPI em produção (coberta por teste com mock; o fluxo real depende de rede externa).
- Fluxo de e-mail em SMTP real (mailer padrão é `log`; recuperação coberta por E2E lendo o log).
- Execução do workflow no GitHub Actions (CI escrito, não executado aqui).
- Windows/macOS.

## Correções aplicadas nesta rodada

- Acessibilidade: erros inline com `id` + `role="alert"` + `aria-invalid`/`aria-describedby` nos formulários; remoção de `aria-label` redundante nos botões do quadro (conflito WCAG 2.5.3 detectado pelo axe); cor `--warn` escurecida para contraste AA.
- E2E: axe com color-contrast ativo (removido `disableRules(['color-contrast'])`), teste de contraste calculado por estilo, teste de reduced-motion/assinatura, verificação de links internos e meta/OG/canonical.
- Landing: página de venda completa (problema/solução, prova com capturas, limites, planos configuráveis `site/config/plans.json`, FAQ, CTAs, footer com autor/licença/termos), animação de assinatura (swing-in das etiquetas) + reveal + contadores reais, `prefers-reduced-motion`.
- Tooling/docs: `composer check`, scripts npm, Prettier, LICENSE, CONTRIBUTING, SECURITY, CODE_OF_CONDUCT, CI, templates, AGENTS.md curto, `.env.example` comentado, README EN/PT-BR, `docs/decisions.md` com tabela de referência (laravel/laravel).

## Risco residual

- O contador da landing usa número estático (60) alinhado aos testes atuais; se a contagem de testes mudar, atualizar o número na landing.
- O `sitemap.xml` usa domínio fixo (`zelo.edsondev.com.br`); ajustar se o domínio público mudar.
