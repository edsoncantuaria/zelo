<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\CompetencyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Competency extends Model
{
    /**
     * @property int $id
     * @property int $contract_id
     * @property CarbonImmutable $reference_month
     * @property CarbonImmutable $due_on
     * @property int $amount_cents
     * @property CarbonImmutable|null $received_at
     * @property string|null $payment_method
     * @property-read Contract $contract
     * @property-read Receipt|null $receipt
     */

    /** @use HasFactory<CompetencyFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'aguardando';

    public const STATUS_LATE = 'atrasado';

    public const STATUS_PAID = 'recebido';

    /**
     * @var list<string>
     */
    public const PAYMENT_METHODS = ['pix', 'dinheiro', 'transferencia', 'outro'];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'contract_id',
        'reference_month',
        'due_on',
        'amount_cents',
        'received_at',
        'payment_method',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reference_month' => 'immutable_date',
            'due_on' => 'immutable_date',
            'received_at' => 'immutable_date',
            'amount_cents' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Contract, $this>
     */
    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    /**
     * @return HasOne<Receipt, $this>
     */
    public function receipt(): HasOne
    {
        return $this->hasOne(Receipt::class);
    }

    public function status(?CarbonImmutable $today = null): string
    {
        if ($this->received_at !== null) {
            return self::STATUS_PAID;
        }

        $today ??= CarbonImmutable::today();
        $dueOn = CarbonImmutable::parse($this->due_on);

        if ($dueOn->lt($today->startOfDay())) {
            return self::STATUS_LATE;
        }

        return self::STATUS_PENDING;
    }

    public function isPaid(): bool
    {
        return $this->received_at !== null;
    }

    public function statusLabel(?CarbonImmutable $today = null): string
    {
        return match ($this->status($today)) {
            self::STATUS_PAID => 'Recebido',
            self::STATUS_LATE => 'Atrasado',
            default => 'Aguardando',
        };
    }

    public function referenceLabel(): string
    {
        return CarbonImmutable::parse($this->reference_month)->locale('pt_BR')->translatedFormat('F/Y');
    }
}
