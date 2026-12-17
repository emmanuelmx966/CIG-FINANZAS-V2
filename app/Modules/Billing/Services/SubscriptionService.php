<?php

namespace App\Modules\Billing\Services;

use App\Models\User;
use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Models\Subscription;
use App\Modules\Billing\Repositories\Contracts\PlanRepositoryInterface;
use App\Modules\Billing\Repositories\Contracts\SubscriptionRepositoryInterface;
use Illuminate\Validation\ValidationException;

class SubscriptionService
{
    public function __construct(
        private SubscriptionRepositoryInterface $subscriptions,
        private PlanRepositoryInterface $plans,
    ) {}

    public function subscribe(User $user, string $planCode, string $billingCycle = 'monthly'): Subscription
    {
        $plan = $this->plans->findByCode($planCode);

        if (!$plan || !$plan->is_active) {
            throw ValidationException::withMessages([
                'plan' => __('billing.plan_not_available'),
            ]);
        }

        if (!in_array($billingCycle, ['monthly', 'yearly'], true)) {
            throw ValidationException::withMessages([
                'billing_cycle' => __('billing.invalid_billing_cycle'),
            ]);
        }

        // Cancelar suscripción activa existente (si hay)
        $existing = $this->subscriptions->findActiveForUser($user->id);
        if ($existing) {
            $this->cancel($existing->id, 'replaced_by_new_plan');
        }

        $now = now();
        $isTrialing = $plan->trial_days > 0 && !$plan->isFree();

        $periodEnd = $billingCycle === 'yearly'
            ? $now->copy()->addYear()
            : $now->copy()->addMonth();

        $data = [
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => $isTrialing ? 'trialing' : 'active',
            'billing_cycle' => $billingCycle,
            'current_period_start' => $now,
            'current_period_end' => $periodEnd,
        ];

        if ($isTrialing) {
            $data['trial_ends_at'] = $now->copy()->addDays($plan->trial_days);
        }

        return $this->subscriptions->create($data);
    }

    public function cancel(string $subscriptionId, ?string $reason = null): Subscription
    {
        return $this->subscriptions->update($subscriptionId, [
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $reason,
        ]);
    }

    public function activePlanFor(User $user): ?Plan
    {
        $subscription = $this->subscriptions->findActiveForUser($user->id);
        return $subscription?->plan;
    }

    public function hasFeature(User $user, string $feature): bool
    {
        $plan = $this->activePlanFor($user);

        if (!$plan) {
            // Fallback: plan free si existe y está activo
            $plan = $this->plans->findByCode('free');
            if (!$plan || !$plan->is_active) {
                return false;
            }
        }

        return $plan->hasFeature($feature);
    }
}