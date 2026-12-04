<?php

namespace App\Domain\Rent;

use Carbon\CarbonImmutable;
use InvalidArgumentException;

final class Competencies
{
    /**
     * Gera as competências mensais de um contrato.
     *
     * Regras:
     * - primeira competência = mês do início, valor cheio (sem pró-rata);
     * - dia de vencimento entre 1 e 28;
     * - gera até o mês final informado (inclusive), respeitando o fim do contrato;
     * - contrato encerrado no meio do mês ainda gera a competência daquele mês.
     *
     * @return list<array{reference_month: CarbonImmutable, due_on: CarbonImmutable, amount_cents: int}>
     */
    public static function forContract(
        CarbonImmutable $startsOn,
        ?CarbonImmutable $endsOn,
        int $dueDay,
        int $monthlyRentCents,
        CarbonImmutable $throughMonth,
    ): array {
        if ($dueDay < 1 || $dueDay > 28) {
            throw new InvalidArgumentException('O dia de vencimento deve ficar entre 1 e 28.');
        }

        if ($monthlyRentCents < 0) {
            throw new InvalidArgumentException('O valor do aluguel não pode ser negativo.');
        }

        $start = $startsOn->startOfMonth();
        $limit = $throughMonth->startOfMonth();

        if ($endsOn !== null) {
            $endMonth = $endsOn->startOfMonth();
            if ($endMonth->lessThan($limit)) {
                $limit = $endMonth;
            }
        }

        if ($limit->lessThan($start)) {
            return [];
        }

        $items = [];
        $cursor = $start;

        while ($cursor->lessThanOrEqualTo($limit)) {
            $items[] = [
                'reference_month' => $cursor,
                'due_on' => $cursor->day($dueDay),
                'amount_cents' => $monthlyRentCents,
            ];
            $cursor = $cursor->addMonthNoOverflow()->startOfMonth();
        }

        return $items;
    }
}
