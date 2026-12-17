<?php

namespace Database\Factories;

use App\Models\User;
use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition(): array
    {
        $start = now();

        return [
            'user_id' => User::factory(),
            'plan_id' => Plan::factory(),
            'status' => 'active',
            'billing_cycle' => 'monthly',
            'current_period_start' => $start,
            'current_period_end' => $start->copy()->addMonth(),
            'trial_ends_at' => null,
            'cancelled_at' => null,
            'cancellation_reason' => null,
            'payment_gateway' => null,
            'gateway_subscription_id' => null,
        ];
    }

    public function trialing(): static
    {
        return $this->state(fn () => [
            'status' => 'trialing',
            'trial_ends_at' => now()->addDays(14),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn () => [
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);
    }

    public function yearly(): static
    {
        return $this->state(fn () => [
            'billing_cycle' => 'yearly',
            'current_period_end' => now()->addYear(),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn () => [
            'current_period_end' => now()->subDay(),
        ]);
    }
}