# Changelog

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
