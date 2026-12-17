<?php

namespace App\Modules\Billing\Repositories\Contracts;

use App\Modules\Billing\Models\Plan;
use Illuminate\Support\Collection;

interface PlanRepositoryInterface
{
    public function findById(string $id): ?Plan;
    public function findByCode(string $code): ?Plan;
    public function activeOrdered(): Collection;
    public function all(): Collection;
    public function create(array $data): Plan;
    public function update(string $id, array $data): Plan;
    public function delete(string $id): bool;
}