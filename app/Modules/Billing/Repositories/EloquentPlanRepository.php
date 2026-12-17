<?php

namespace App\Modules\Billing\Repositories;

use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Repositories\Contracts\PlanRepositoryInterface;
use Illuminate\Support\Collection;

class EloquentPlanRepository implements PlanRepositoryInterface
{
    public function findById(string $id): ?Plan
    {
        return Plan::find($id);
    }

    public function findByCode(string $code): ?Plan
    {
        return Plan::where('code', $code)->first();
    }

    public function activeOrdered(): Collection
    {
        return Plan::active()->ordered()->get();
    }

    public function all(): Collection
    {
        return Plan::ordered()->get();
    }

    public function create(array $data): Plan
    {
        return Plan::create($data);
    }

    public function update(string $id, array $data): Plan
    {
        $plan = Plan::findOrFail($id);
        $plan->update($data);
        return $plan->fresh();
    }

    public function delete(string $id): bool
    {
        return (bool) Plan::where('id', $id)->delete();
    }
}