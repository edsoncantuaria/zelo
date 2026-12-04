<?php

namespace App\Http\Controllers;

use App\Models\Competency;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function csv(Request $request): StreamedResponse
    {
        $user = $request->user();
        $year = (int) $request->query('ano', now('America/Sao_Paulo')->year);

        $rows = Competency::query()
            ->whereHas('contract.property', fn ($q) => $q->where('user_id', $user->id))
            ->whereYear('reference_month', $year)
            ->with(['contract.property', 'receipt'])
            ->orderBy('reference_month')
            ->get();

        $filename = "zelo-competencias-{$year}.csv";

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            if ($out === false) {
                return;
            }
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['competencia', 'imovel', 'inquilino', 'vencimento', 'valor_centavos', 'valor_brl', 'status', 'recebido_em', 'forma', 'recibo'], ';');

            foreach ($rows as $competency) {
                $status = $competency->status(CarbonImmutable::today('America/Sao_Paulo'));
                fputcsv($out, [
                    CarbonImmutable::parse($competency->reference_month)->format('Y-m'),
                    $competency->contract->property->nickname,
                    $competency->contract->tenant_name,
                    CarbonImmutable::parse($competency->due_on)->format('Y-m-d'),
                    $competency->amount_cents,
                    number_format($competency->amount_cents / 100, 2, ',', '.'),
                    $status,
                    $competency->received_at ? CarbonImmutable::parse($competency->received_at)->format('Y-m-d') : null,
                    $competency->payment_method,
                    $competency->receipt?->number,
                ], ';');
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function backup(Request $request)
    {
        $user = $request->user()->load([
            'properties.contracts.competencies.receipt',
        ]);

        $properties = [];
        foreach ($user->properties as $property) {
            $contracts = [];
            foreach ($property->contracts as $contract) {
                $competencies = [];
                foreach ($contract->competencies as $competency) {
                    $competencies[] = [
                        'competencia' => CarbonImmutable::parse($competency->reference_month)->format('Y-m'),
                        'vencimento' => CarbonImmutable::parse($competency->due_on)->toDateString(),
                        'valor_centavos' => $competency->amount_cents,
                        'recebido_em' => $competency->received_at ? CarbonImmutable::parse($competency->received_at)->toDateString() : null,
                        'forma' => $competency->payment_method,
                        'recibo' => $competency->receipt ? [
                            'numero' => $competency->receipt->number,
                            'cancelado_em' => $competency->receipt->cancelled_at ? CarbonImmutable::parse($competency->receipt->cancelled_at)->toIso8601String() : null,
                            'motivo_cancelamento' => $competency->receipt->cancel_reason,
                        ] : null,
                    ];
                }
                $contracts[] = [
                    'inquilino' => $contract->tenant_name,
                    'documento_inquilino' => $contract->tenant_document,
                    'valor_mensal_centavos' => $contract->monthly_rent_cents,
                    'dia_vencimento' => $contract->due_day,
                    'inicio' => CarbonImmutable::parse($contract->starts_on)->toDateString(),
                    'fim' => $contract->ends_on ? CarbonImmutable::parse($contract->ends_on)->toDateString() : null,
                    'competencias' => $competencies,
                ];
            }
            $properties[] = [
                'apelido' => $property->nickname,
                'endereco' => $property->address,
                'cidade' => $property->city,
                'uf' => $property->state,
                'observacoes' => $property->notes,
                'contratos' => $contracts,
            ];
        }

        $payload = [
            'exportado_em' => now('America/Sao_Paulo')->toIso8601String(),
            'locador' => [
                'nome' => $user->name,
                'email' => $user->email,
                'cpf' => $user->cpf,
                'cidade' => $user->city,
            ],
            'imoveis' => $properties,
        ];

        $filename = 'zelo-backup-'.now('America/Sao_Paulo')->format('Y-m-d').'.json';

        return response()->json($payload, 200, [
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
