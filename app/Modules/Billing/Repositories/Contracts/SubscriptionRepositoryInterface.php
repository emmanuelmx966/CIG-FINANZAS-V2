<?php

namespace App\Modules\Billing\Repositories\Contracts;

use App\Modules\Billing\Models\Subscription;
use Illuminate\Support\Collection;

interface SubscriptionRepositoryInterface
{
    public function findById(string $id): ?Subscription;
    public function findActiveForUser(string $userId): ?Subscription;
    public function allForUser(string $userId): Collection;
    public function create(array $data): Subscription;
    public function update(string $id, array $data): Subscription;
    public function delete(string $id): bool;
}