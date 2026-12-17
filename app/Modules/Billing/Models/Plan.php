<?php

namespace App\Modules\Billing\Models;

use Database\Factories\PlanFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Plan extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'plans';

    protected $fillable = [
        'code',
        'name_es',
        'name_en',
        'description_es',
        'description_en',
        'currency_code',
        'monthly_price',
        'yearly_price',
        'trial_days',
        'features',
        'max_accounts',
        'max_transactions_month',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'monthly_price' => 'decimal:4',
            'yearly_price' => 'decimal:4',
            'trial_days' => 'integer',
            'max_accounts' => 'integer',
            'max_transactions_month' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Override factory resolution: by convention Laravel would look for
     * Database\Factories\Modules\Billing\Models\PlanFactory, but our
     * factory lives in Database\Factories\PlanFactory.
     */
    protected static function newFactory(): Factory
    {
        return PlanFactory::new();
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function hasFeature(string $feature): bool
    {
        return in_array($feature, $this->features ?? [], true);
    }

    public function isFree(): bool
    {
        return (float) $this->monthly_price === 0.0 && (float) $this->yearly_price === 0.0;
    }
}