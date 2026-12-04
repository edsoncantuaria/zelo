# Zelo

Aplicativo web para locador pessoa física (1 a 10 imóveis) controlar aluguéis, marcar recebimento e emitir recibo em PDF.

## O que faz

- Cadastro de imóveis e contratos.
- Quadro do mês com competências por contrato (aguardando, atrasado, recebido).
- Marcação de recebimento com data e forma (Pix, dinheiro, transferência, outro).
- Emissão de recibo com número sequencial por locador (`ZL-000001`), valor por extenso e PDF A4.
- Link público assinado (30 dias) para visualização do recibo.
- Cancelamento de recibo com motivo (recibo permanece listado).
- Exportação CSV das competências do ano e backup JSON.
- Conta com alteração de senha e exclusão.

## O que não faz

- Não gera boleto nem cobrança bancária.
- Não recebe Pix nem confirma pagamento automaticamente.
- Não calcula multa, juros, IPCA ou IGPM.
- Não faz contrato de locação nem garantia locatícia.
- Não calcula imposto de renda nem carnê-leão.
- Não é sistema de imobiliária nem integração bancária.
- Não registra recebimento parcial nesta versão.

## Stack

- PHP 8.3+ / Laravel 13
- SQLite
- Blade + Alpine.js + Tailwind CSS 4 (Vite)
- barryvdh/laravel-dompdf
- PHPUnit, Playwright + axe, Pint, Larastan

## Requisitos

- PHP 8.3+ com extensões comuns do Laravel (sqlite, mbstring, xml, curl, gd)
- Composer
- Node.js 20+

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Acesse `http://localhost:8000`.

### Demo (seeder)

- E-mail: `demo@zelo.example`
- Senha: `senha-demo-1234`

O seeder cria um locador fictício com 3 imóveis e histórico pago até o mês retrasado.

## Testes e qualidade

```bash
php artisan test
./vendor/bin/pint --test
./vendor/bin/phpstan analyse --memory-limit=512M
npx playwright test
```

O Playwright sobe o servidor na porta `18030` com banco isolado (`database/e2e.sqlite`) e `ZELO_RATE_LIMIT=1000`.

## Configuração

- `ZELO_RATE_LIMIT` (padrão `5`): tentativas por minuto para login, registro e recuperação de senha. A suíte Playwright usa `1000` apenas no servidor de teste.

## Documentos

- [Especificação](docs/ESPECIFICACAO.md)
- [Design](design/design-system.md)
- [Revisão](docs/revisao.md)
- [Legal](LEGAL.md)
- [Changelog](CHANGELOG.md)
