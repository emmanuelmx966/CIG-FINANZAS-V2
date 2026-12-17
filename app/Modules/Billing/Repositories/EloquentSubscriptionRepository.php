<?php

namespace App\Modules\Billing\Repositories;

use App\Modules\Billing\Models\Subscription;
use App\Modules\Billing\Repositories\Contracts\SubscriptionRepositoryInterface;
use Illuminate\Support\Collection;

class EloquentSubscriptionRepository implements SubscriptionRepositoryInterface
{
    public function findById(string $id): ?Subscription
    {
        return Subscription::with('plan')->find($id);
    }

    public function findActiveForUser(string $userId): ?Subscription
    {
        return Subscription::with('plan')
            ->where('user_id', $userId)
            ->active()
            ->latest()
            ->first();
    }

    public function allForUser(string $userId): Collection
    {
        return Subscription::with('plan')
            ->where('user_id', $userId)
            ->latest()
            ->get();
    }

    public function create(array $data): Subscription
    {
        return Subscription::create($data);
    }

    public function update(string $id, array $data): Subscription
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->update($data);
        return $subscription->fresh();
    }

    public function delete(string $id): bool
    {
        return (bool) Subscription::where('id', $id)->delete();
    }
}