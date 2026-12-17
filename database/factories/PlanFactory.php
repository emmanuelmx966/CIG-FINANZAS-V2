<?php

namespace Database\Factories;

use App\Modules\Billing\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlanFactory extends Factory
{
    protected $model = Plan::class;

    public function definition(): array
    {
        $slug = fake()->unique()->slug(2);

        return [
            'code' => 'plan_' . str_replace('-', '_', $slug),
            'name_es' => 'Plan ' . fake()->word(),
            'name_en' => 'Plan ' . fake()->word(),
            'description_es' => fake()->sentence(),
            'description_en' => fake()->sentence(),
            'currency_code' => 'USD',
            'monthly_price' => fake()->randomFloat(4, 0, 50),
            'yearly_price' => fake()->randomFloat(4, 0, 500),
            'trial_days' => fake()->randomElement([0, 7, 14, 30]),
            'features' => ['transactions'],
            'max_accounts' => fake()->randomElement([null, 2, 10]),
            'max_transactions_month' => fake()->randomElement([null, 100, 2000]),
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }

    public function free(): static
    {
        return $this->state(fn () => [
            'code' => 'free',
            'name_es' => 'Gratis',
            'name_en' => 'Free',
            'monthly_price' => 0,
            'yearly_price' => 0,
            'trial_days' => 0,
            'features' => ['transactions', 'basic_reports'],
            'max_accounts' => 2,
            'max_transactions_month' => 100,
            'sort_order' => 1,
        ]);
    }

    public function pro(): static
    {
        return $this->state(fn () => [
            'code' => 'pro',
            'name_es' => 'Pro',
            'name_en' => 'Pro',
            'monthly_price' => 9.99,
            'yearly_price' => 99.00,
            'trial_days' => 14,
            'features' => ['transactions', 'budgets', 'goals', 'basic_reports', 'custom_categories'],
            'max_accounts' => 10,
            'max_transactions_month' => 2000,
            'sort_order' => 2,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'is_active' => false,
        ]);
    }

    public function withoutTrial(): static
    {
        return $this->state(fn () => [
            'trial_days' => 0,
        ]);
    }
}