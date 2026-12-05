<a id="readme-top"></a>

<div align="center">

# Zelo

**Controle de aluguéis para locadores pessoa física. Marque o recebido e emita recibos em PDF.**

Para quem tem de 1 a 10 imóveis e quer saber o que venceu, o que foi recebido e ter o recibo pronto — sem planilha.

[Quickstart](#quickstart) · [O que é](#o-que-é) · [Instalar](#instalar) · [Testes](#como-testar) · [Licença](#licença)

**[English](README.md) · [Português (Brasil)](README.pt-BR.md)**

![CI](https://github.com/edsoncantuaria/zelo/actions/workflows/ci.yml/badge.svg)
![Licença](https://img.shields.io/badge/licen%C3%A7a-MIT-1F6B4A)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-4F5B93)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20)

</div>

> [!IMPORTANT]
> O Zelo é uma demonstração/local-first para controle de recebimentos e recibos. Não processa pagamentos, não emite cobrança bancária, não confirma Pix e não substitui orientação contábil, jurídica ou fiscal. Não use dados reais na demonstração pública.

<p align="center">
  <img src="docs/assets/preview.gif" alt="Fluxo do Zelo: landing, login, quadro do mês, marcação de recebido e recibos" width="760">
</p>

## Links rápidos

- [Documentação de decisões](docs/decisions.md)
- [Especificação](docs/ESPECIFICACAO.md)
- [Revisão / nota](docs/revisao.md)
- [Termos e privacidade](LEGAL.md)
- [Changelog](CHANGELOG.md)

## O que é

O Zelo é um aplicativo web para locador pessoa física controlar aluguéis de poucos imóveis. Ele organiza imóveis e contratos, monta o quadro do mês com o status de cada competência (aguardando, atrasado, recebido) e gera recibos em PDF com numeração sequencial por locador.

O foco é o básico que dá trabalho no dia a dia: saber quem pagou, registrar a data e a forma do recebimento, emitir um recibo correto e manter histórico exportável. O produto roda com Laravel + SQLite, sem depender de serviços externos para o fluxo principal.

## O que não é

- Não gera boleto nem cobrança bancária.
- Não recebe Pix nem confirma pagamento automaticamente.
- Não calcula multa, juros, IPCA ou IGPM.
- Não faz contrato de locação nem garantia locatícia.
- Não calcula imposto de renda nem carnê-leão.
- Não é sistema de imobiliária nem integração bancária.
- Não registra recebimento parcial nesta versão.

## Quickstart

```bash
composer run setup
php artisan db:seed
php artisan serve
```

Saída esperada (resumo): o `setup` instala dependências, cria `.env`, gera a chave, roda migrations e faz o build; o `serve` sobe o app em `http://127.0.0.1:8000`.

```text
INFO  Server running on [http://127.0.0.1:8000].
Press Ctrl+C to stop the server
```

Abra `http://127.0.0.1:8000`.

Demonstração local (criada pelo seeder):
- E-mail: `demo@zelo.example`
- Senha: `senha-demo-1234`

## Recursos

| O que você pode verificar | Onde |
|---|---|
| Quadro do mês com status por contrato | `/painel` (após login) |
| Marcar recebimento (data + forma) | botão “Marcar recebido” no quadro |
| Recibo em PDF com valor por extenso | `/recibos` → abrir recibo → baixar PDF |
| Link público assinado do recibo (30 dias) | página do recibo |
| Cadastro de imóvel e contrato | `/imoveis` |
| Exportação CSV e backup JSON | `/conta` |
| Landing de venda com demo interativa | `/` |

## O que faz

- Cadastro de imóveis e contratos.
- Quadro do mês com competências por contrato (aguardando, atrasado, recebido).
- Marcação de recebimento com data e forma (Pix, dinheiro, transferência, outro).
- Emissão de recibo com número sequencial por locador (`ZL-000001`), valor por extenso e PDF A4.
- Link público assinado (30 dias) para visualização do recibo.
- Cancelamento de recibo com motivo (recibo permanece listado).
- Exportação CSV das competências do ano e backup JSON.
- Conta com alteração de senha e exclusão.

## O que valida

| Validação | Comportamento | Teste |
|---|---|---|
| CPF do locador/inquilino | Rejeita CPF com dígitos verificadores inválidos; aceita CPF válido | [`tests/Unit/Rules/CpfTest.php`](tests/Unit/Rules/CpfTest.php) |
| CNPJ do inquilino | Rejeita CNPJ inválido; aceita CNPJ válido e formata | [`tests/Unit/Domain/Document/CnpjTest.php`](tests/Unit/Domain/Document/CnpjTest.php) |
| Dia de vencimento 1–28 | Recusa dia 0/29+; gera vencimentos válidos no mês | [`tests/Unit/Domain/Rent/CompetenciesTest.php`](tests/Unit/Domain/Rent/CompetenciesTest.php) |
| Valor do aluguel > 0 | Valor zerado/negativo é recusado (form request e domínio) | [`tests/Unit/Domain/Rent/CompetenciesTest.php`](tests/Unit/Domain/Rent/CompetenciesTest.php) |
| Datas do contrato | Fim não pode ser anterior ao início; competências respeitam o fim | [`tests/Unit/Domain/Rent/CompetenciesTest.php`](tests/Unit/Domain/Rent/CompetenciesTest.php) |
| Competências sem duplicar | Sincronizador não sobrescreve ajuste manual nem duplica mês | [`tests/Feature/CompetencyAndReceiptTest.php`](tests/Feature/CompetencyAndReceiptTest.php) |
| Recibo duplicado bloqueado | Competência com recibo ativo não gera outro recibo | [`tests/Feature/CompetencyAndReceiptTest.php`](tests/Feature/CompetencyAndReceiptTest.php) |
| Valor por extenso | Converte centavos para reais/centavos por extenso (pt-BR) | [`tests/Unit/Domain/Money/AmountInWordsTest.php`](tests/Unit/Domain/Money/AmountInWordsTest.php) |
| URL assinada do recibo | Link público válido abre; assinatura inválida é rejeitada | [`tests/Feature/CompetencyAndReceiptTest.php`](tests/Feature/CompetencyAndReceiptTest.php) |
| Autorização por dono | Usuário não acessa/atua em dados de outro usuário | [`tests/Feature/AuthorizationTest.php`](tests/Feature/AuthorizationTest.php) |
| Autenticação e senha | Login, registro, recuperação de senha e proteção de rotas | [`tests/Feature/AuthTest.php`](tests/Feature/AuthTest.php) |
| Cabeçalhos de segurança | CSP, nosniff, referrer e permissions policy nas respostas | [`tests/Feature/SecurityHeadersTest.php`](tests/Feature/SecurityHeadersTest.php) |

## Capturas

| Tela | Claro | Escuro |
|---|---|---|
| Landing | ![Landing claro](docs/screenshots/landing-light.png) | ![Landing escuro](docs/screenshots/landing-dark.png) |
| Quadro do mês | ![Quadro claro](docs/screenshots/quadro-light.png) | ![Quadro escuro](docs/screenshots/quadro-dark.png) |
| Imóveis | ![Imóveis claro](docs/screenshots/imoveis-light.png) | ![Imóveis escuro](docs/screenshots/imoveis-dark.png) |
| Recibos | ![Recibos claro](docs/screenshots/recibos-light.png) | ![Recibos escuro](docs/screenshots/recibos-dark.png) |
| Login | ![Login claro](docs/screenshots/login-light.png) | — |

Capturas mobile: [landing](docs/screenshots/landing-mobile.png) · [quadro](docs/screenshots/quadro-mobile.png) · [imóveis](docs/screenshots/imoveis-mobile.png) · [recibos](docs/screenshots/recibos-mobile.png).

## Requisitos

- PHP 8.3+ (testado com PHP 8.4) com extensões: sqlite, mbstring, xml, curl, gd, dom
- Composer
- Node.js 20+

## Instalar

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
```

## Rodar a partir do código

```bash
php artisan serve
```

Para desenvolvimento com hot reload do Vite:

```bash
npm run dev
```

## Como testar

Comando de verificação (o mesmo da CI):

```bash
composer check
```

O `composer check` executa: Pint (`--test`), PHPStan/Larastan (nível 5) e `php artisan test`.

Testes end-to-end (Playwright):

```bash
npx playwright install chromium
npm run test:e2e
```

A suíte E2E sobe o servidor na porta `18030` com banco isolado (`database/e2e.sqlite`) e `ZELO_RATE_LIMIT=1000`.

Capturas e GIF (script determinístico):

```bash
npm run screenshots
```

## Decisões

| Pasta | Responsabilidade |
|---|---|
| `app/Domain/` | Regras puras (CPF/CNPJ, valor por extenso, geração de competências) |
| `app/Http/Controllers/` | Controladores HTTP finos (orquestram request/response) |
| `app/Http/Requests/` | Validação de entrada |
| `app/Models/` | Modelos Eloquent e casts |
| `app/Policies/` | Autorização por dono |
| `app/Services/` | Serviços de aplicação (sincronização de competências, consulta CNPJ) |
| `resources/views/` | Views Blade (landing + app) |
| `tests/Unit`, `tests/Feature` | Testes PHPUnit |
| `e2e/` | Testes Playwright (UI, fluxo, acessibilidade) |
| `docs/` | Especificação, decisões, revisão |

- **Por que SQLite?** Controle local, zero infraestrutura, backup simples para 1–10 imóveis.
- **Por que Laravel + Blade?** CRUD sólido, autenticação, políticas e testes maduros com pouca superfície.
- **Por que sem cobrança/Pix automático?** O escopo é controle e recibo; cobrança bancária exige compliance e operação que não cabem no produto.

Mais detalhes: [docs/decisions.md](docs/decisions.md).

## i18n

A interface é em português (pt-BR), voltada a locadores no Brasil. O README existe em inglês (resumo) e português (completo).

## Perguntas frequentes

**O Zelo confirma pagamento de Pix?** Não. O recebimento é marcado manualmente.

**Posso ter mais de um imóvel?** Sim, o foco é de 1 a 10 imóveis.

**O recibo vale como comprovante?** O recibo registra os dados informados (locador, inquilino, imóvel, período, valor e forma). A validade jurídica depende do contexto; o Zelo não presta assessoria jurídica.

## Limitações conhecidas

- Sem recebimento parcial.
- Sem cálculo automático de reajuste (IPCA/IGPM) — você informa o novo valor.
- O link público do recibo é válido por 30 dias a partir da emissão/visualização.

## Roadmap

- [x] Cadastro de imóveis e contratos
- [x] Quadro do mês com status
- [x] Recibo em PDF com valor por extenso
- [x] Exportação CSV e backup JSON
- [x] Landing de venda com demonstração interativa
- [ ] Recebimento parcial
- [ ] Lembretes de vencimento

## Contribuindo

Veja [CONTRIBUTING.md](CONTRIBUTING.md). Para relatar vulnerabilidade, veja [SECURITY.md](SECURITY.md).

## Licença

[MIT](LICENSE) © Edson Cantuaria.

## Privacidade

Veja [LEGAL.md](LEGAL.md). O Zelo não coleta telemetria; os dados ficam no banco configurado na sua instalação.

---

Feito por [Edson Cantuaria](https://edsondev.com.br).
