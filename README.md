<a id="readme-top"></a>

<div align="center">

# Zelo

**Rental tracking for individual landlords in Brazil. Mark payments received and issue PDF receipts.**

For landlords with 1–10 properties who want a clear monthly view and a ready receipt — no spreadsheet.

[Quickstart](#quickstart) · [What it is](#what-it-is) · [Tests](#how-to-test) · [License](#license)

**[English](README.md) · [Português (Brasil)](README.pt-BR.md)**

![CI](https://github.com/edsoncantuaria/zelo/actions/workflows/ci.yml/badge.svg)
![License](https://img.shields.io/badge/license-MIT-1F6B4A)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-4F5B93)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20)

</div>

> [!IMPORTANT]
> Zelo is a local-first demo for tracking rent receipts. It does not process payments, issue bank slips, confirm Pix, or replace accounting/legal/tax advice. Do not use real personal data in the public demo.

<p align="center">
  <img src="docs/assets/preview.gif" alt="Zelo flow: landing, login, monthly board, marking a payment as received, and receipts" width="760">
</p>

## What it is

Zelo is a Laravel web app for Brazilian individual landlords (1–10 properties). It tracks properties and contracts, shows a monthly board (pending/late/paid), and issues numbered PDF receipts with the amount in words. The UI is in Brazilian Portuguese (pt-BR).

It does **not** handle bank collection, Pix confirmation, fines/interest/index adjustments, lease contracts, or tax calculations.

## Run as a demo (Docker)

Production image, port 3000, SQLite in a volume at `/data`:

```sh
docker build -t edsondev-demo-zelo .
docker run -d --name edsondev-demo-zelo -p 3000:3000 \
  -e APP_URL=https://zelo.edsondev.com.br -e TRUSTED_PROXIES='*' \
  -e ZELO_SEED_DEMO=true -e DEMO_RESET_HOURS=6 -m 192m -v zelo_data:/data edsondev-demo-zelo
```

On the first boot the entrypoint generates a random `APP_KEY` persisted in the volume (`/data/app_key.txt`, never
committed), runs the migrations and, with `ZELO_SEED_DEMO=true`, the existing `DemoSeeder` (login `demo@zelo.example` /
`senha-demo-1234`). Every `DEMO_RESET_HOURS` hours (default 6; `0` disables it) the database is recreated with
`migrate:fresh --seed` without stopping the container. Health check: `GET /health` (also used by the Docker `HEALTHCHECK`).

## What it validates

Input/business rules (CPF/CNPJ, due day 1–28, rent amount > 0, contract dates, duplicate receipt, signed receipt URL, owner authorization) are covered by automated tests — see the full table in [README.pt-BR.md](README.pt-BR.md#o-que-valida).

## Quickstart

```bash
composer run setup
php artisan db:seed
php artisan serve
```

Expected output (server): `INFO  Server running on [http://127.0.0.1:8000].`

Open `http://127.0.0.1:8000`.

Local demo (created by the seeder): `demo@zelo.example` / `senha-demo-1234`.

## How to test

```bash
composer check
```

Runs Pint, PHPStan/Larastan (level 5) and the PHPUnit suite — the same command used in CI.

## License

[MIT](LICENSE) © Edson Cantuaria. Full documentation (pt-BR): [README.pt-BR.md](README.pt-BR.md).
