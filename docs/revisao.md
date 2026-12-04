# Revisão

## Números reais (executados nesta máquina)

- PHPUnit: **51 testes**, **150 asserções**, passando (`php artisan test`).
- Pint: passando (`./vendor/bin/pint --test`).
- Larastan: **0 erros**, nível 5 (`./vendor/bin/phpstan analyse --memory-limit=512M`).
- Playwright: **8 testes** passando (`npx playwright test`), incluindo verificações de axe (regras sérias/críticas) e viewports 1440/768/360 em claro/escuro.
- Rotas: **40 rotas** (`php artisan route:list --except-vendor`).

## O que foi validado

- Competências: geração mensal, início no meio do mês (sem pró-rata), fim de contrato, limite antes do início, rejeição de dia 29 e de valor negativo (testes unitários).
- Valor por extenso em português: casos pedidos (0, 1, 21, 101, 1.000, 1.001, 2.500,50, 1.000.000,01) e extras (centavos, cem, dois milhões).
- Estados derivados com `Carbon::setTestNow`: aguardando, atrasado, recebido.
- Numeração de recibo por locador: sequência `ZL-000001`, `ZL-000002` e sequência independente por outro locador.
- Recibo: emissão, visualização, PDF gerado (content-type e conteúdo esperado na tela), URL assinada válida e rejeição sem assinatura.
- Recuperação de senha real: envio de notificação, leitura do token, redefinição e login com a nova senha (PHPUnit) e fluxo ponta a ponta lendo o link do log (Playwright, com usuário próprio).
- Autorização/IDOR: rotas de imóvel, contrato, competência, recibo e exportação protegidas.
- Cabeçalhos de segurança presentes (CSP com nonce, X-Frame-Options, X-Content-Type-Options, Referrer-Policy).
- UI: landing, login, registro, recuperação, quadro, imóveis, recibos e modal de recebimento verificados por Playwright+axe em 1440/768/360, claro/escuro, sem overflow horizontal.

## Nota honesta

- O Dockerfile **não foi buildado** (pedido explícito para não fazer build Docker).
- A "concorrência simples" da numeração foi validada por sequência transacional e teste automatizado de geração sequencial; não houve teste de corrida com múltiplos processos simultâneos.
- O envio de e-mail foi validado pelo mecanismo de notificação do Laravel e pelo fluxo com `MAIL_MAILER=log`/notificação fake; não houve envio SMTP real.
- O PDF foi validado por resposta HTTP, content-type, nome do arquivo e conteúdo esperado na visualização HTML; não houve inspeção binária profunda do PDF além da geração bem-sucedida.
- Os testes de navegador rodaram no Google Chrome instalado nesta máquina (Playwright channel `chrome`, headless).
- O visual foi implementado conforme o design system do Zelo (base fria + latão, tipografia Bricolage Grotesque/Instrument Sans), mas não passou por revisão humana de design além das checagens automatizadas e capturas.
- Não há cobrança, Pix automático, boleto, cálculo de reajuste por índice, recebimento parcial ou integração bancária — limites intencionais da versão.
