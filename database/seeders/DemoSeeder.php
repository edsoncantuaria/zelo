<?php

namespace Database\Seeders;

use App\Domain\Money\AmountInWords;
use App\Models\Competency;
use App\Models\Contract;
use App\Models\Property;
use App\Models\Receipt;
use App\Models\User;
use App\Services\CompetencySynchronizer;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->updateOrCreate(
            ['email' => 'demo@zelo.example'],
            [
                'name' => 'Marina Costa',
                'cpf' => null,
                'city' => 'Belo Horizonte',
                'password' => Hash::make('senha-demo-1234'),
                'email_verified_at' => now(),
            ]
        );

        $properties = [
            [
                'nickname' => 'Casa do Cedro',
                'address' => 'Rua das Acácias, 120',
                'city' => 'Belo Horizonte',
                'state' => 'MG',
                'tenant_name' => 'João Ribeiro',
                'rent' => 180000,
                'due_day' => 10,
                'starts_on' => '2025-06-01',
            ],
            [
                'nickname' => 'Apto. 302',
                'address' => 'Av. do Contorno, 845, apto 302',
                'city' => 'Belo Horizonte',
                'state' => 'MG',
                'tenant_name' => 'Clara Mendes',
                'rent' => 240000,
                'due_day' => 5,
                'starts_on' => '2025-08-01',
            ],
            [
                'nickname' => 'Loja da Praça',
                'address' => 'Praça Sete, 55, loja 2',
                'city' => 'Belo Horizonte',
                'state' => 'MG',
                'tenant_name' => 'Paulo Araújo',
                'rent' => 150000,
                'due_day' => 15,
                'starts_on' => '2025-10-01',
            ],
        ];

        $today = CarbonImmutable::today('America/Sao_Paulo');
        $paidUntil = $today->startOfMonth()->subMonths(2);
        $sync = new CompetencySynchronizer;

        foreach ($properties as $data) {
            $property = Property::query()->updateOrCreate(
                ['user_id' => $user->id, 'nickname' => $data['nickname']],
                [
                    'address' => $data['address'],
                    'city' => $data['city'],
                    'state' => $data['state'],
                    'notes' => null,
                ]
            );

            $contract = Contract::query()->updateOrCreate(
                ['property_id' => $property->id, 'tenant_name' => $data['tenant_name']],
                [
                    'tenant_document' => null,
                    'monthly_rent_cents' => $data['rent'],
                    'due_day' => $data['due_day'],
                    'starts_on' => $data['starts_on'],
                    'ends_on' => null,
                    'adjustment_note' => 'Reajuste anual; o usuário informa o novo valor.',
                ]
            );

            $sync->sync($contract, $today->startOfMonth());

            $competencies = Competency::query()
                ->where('contract_id', $contract->id)
                ->whereDate('reference_month', '<=', $paidUntil->toDateString())
                ->get();

            foreach ($competencies as $competency) {
                $receivedOn = CarbonImmutable::parse($competency->due_on)->addDays(0);
                $competency->update([
                    'received_at' => $receivedOn->toDateString(),
                    'payment_method' => 'pix',
                ]);

                if ($competency->receipt) {
                    continue;
                }

                $number = Receipt::nextNumberForUser($user->id);
                $reference = CarbonImmutable::parse($competency->reference_month);

                Receipt::query()->create([
                    'user_id' => $user->id,
                    'competency_id' => $competency->id,
                    'number' => $number['number'],
                    'number_int' => $number['number_int'],
                    'landlord_name' => $user->name,
                    'landlord_cpf' => $user->cpf,
                    'landlord_city' => $user->city,
                    'tenant_name' => $contract->tenant_name,
                    'tenant_document' => $contract->tenant_document,
                    'property_nickname' => $property->nickname,
                    'property_address' => $property->address,
                    'property_city_state' => $property->city.'/'.$property->state,
                    'reference_month' => $reference->startOfMonth()->toDateString(),
                    'period_label' => ucfirst($reference->locale('pt_BR')->translatedFormat('F/Y')),
                    'amount_cents' => $competency->amount_cents,
                    'amount_words' => AmountInWords::fromCents((int) $competency->amount_cents),
                    'received_on' => $receivedOn->toDateString(),
                    'payment_method' => 'pix',
                    'issued_on' => $receivedOn->toDateString(),
                    'issued_place' => $user->city,
                ]);
            }
        }
    }
}
