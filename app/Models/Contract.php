<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\ContractFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contract extends Model
{
    /**
     * @property int $id
     * @property int $property_id
     * @property string $tenant_name
     * @property string|null $tenant_document
     * @property int $monthly_rent_cents
     * @property int $due_day
     * @property CarbonImmutable $starts_on
     * @property CarbonImmutable|null $ends_on
     * @property string $adjustment_note
     * @property-read Property $property
     */

    /** @use HasFactory<ContractFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'property_id',
        'tenant_name',
        'tenant_document',
        'monthly_rent_cents',
        'due_day',
        'starts_on',
        'ends_on',
        'adjustment_note',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_on' => 'immutable_date',
            'ends_on' => 'immutable_date',
            'monthly_rent_cents' => 'integer',
            'due_day' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Property, $this>
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * @return HasMany<Competency, $this>
     */
    public function competencies(): HasMany
    {
        return $this->hasMany(Competency::class);
    }

    public function isActive(): bool
    {
        if ($this->ends_on === null) {
            return true;
        }

        $endsOn = CarbonImmutable::parse($this->ends_on);

        return $endsOn->isFuture() || $endsOn->isToday();
    }
}
