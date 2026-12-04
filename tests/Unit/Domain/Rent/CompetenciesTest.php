<?php

namespace Tests\Unit\Domain\Rent;

use App\Domain\Rent\Competencies;
use Carbon\CarbonImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class CompetenciesTest extends TestCase
{
    public function test_gera_competencias_mensais_com_valor_cheio(): void
    {
        $items = Competencies::forContract(
            startsOn: CarbonImmutable::parse('2026-01-10'),
            endsOn: null,
            dueDay: 10,
            monthlyRentCents: 150000,
            throughMonth: CarbonImmutable::parse('2026-03-01'),
        );

        $this->assertCount(3, $items);
        $this->assertSame('2026-01-01', $items[0]['reference_month']->toDateString());
        $this->assertSame('2026-01-10', $items[0]['due_on']->toDateString());
        $this->assertSame(150000, $items[0]['amount_cents']);
        $this->assertSame('2026-03-01', $items[2]['reference_month']->toDateString());
        $this->assertSame('2026-03-10', $items[2]['due_on']->toDateString());
    }

    public function test_primeira_competencia_e_o_mes_do_inicio_sem_pro_rata(): void
    {
        $items = Competencies::forContract(
            startsOn: CarbonImmutable::parse('2026-04-20'),
            endsOn: null,
            dueDay: 5,
            monthlyRentCents: 200000,
            throughMonth: CarbonImmutable::parse('2026-04-01'),
        );

        $this->assertCount(1, $items);
        $this->assertSame('2026-04-01', $items[0]['reference_month']->toDateString());
        $this->assertSame('2026-04-05', $items[0]['due_on']->toDateString());
        $this->assertSame(200000, $items[0]['amount_cents']);
    }

    public function test_respeita_fim_do_contrato_no_meio_do_mes(): void
    {
        $items = Competencies::forContract(
            startsOn: CarbonImmutable::parse('2026-01-01'),
            endsOn: CarbonImmutable::parse('2026-02-15'),
            dueDay: 28,
            monthlyRentCents: 90000,
            throughMonth: CarbonImmutable::parse('2026-06-01'),
        );

        $this->assertCount(2, $items);
        $this->assertSame('2026-02-01', $items[1]['reference_month']->toDateString());
    }

    public function test_nao_gera_quando_limite_antes_do_inicio(): void
    {
        $items = Competencies::forContract(
            startsOn: CarbonImmutable::parse('2026-05-01'),
            endsOn: null,
            dueDay: 10,
            monthlyRentCents: 100000,
            throughMonth: CarbonImmutable::parse('2026-04-01'),
        );

        $this->assertSame([], $items);
    }

    public function test_rejeita_dia_29(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Competencies::forContract(
            startsOn: CarbonImmutable::parse('2026-01-01'),
            endsOn: null,
            dueDay: 29,
            monthlyRentCents: 100000,
            throughMonth: CarbonImmutable::parse('2026-01-01'),
        );
    }

    public function test_rejeita_dia_zero(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Competencies::forContract(
            startsOn: CarbonImmutable::parse('2026-01-01'),
            endsOn: null,
            dueDay: 0,
            monthlyRentCents: 100000,
            throughMonth: CarbonImmutable::parse('2026-01-01'),
        );
    }

    public function test_rejeita_valor_negativo(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Competencies::forContract(
            startsOn: CarbonImmutable::parse('2026-01-01'),
            endsOn: null,
            dueDay: 10,
            monthlyRentCents: -1,
            throughMonth: CarbonImmutable::parse('2026-01-01'),
        );
    }
}
