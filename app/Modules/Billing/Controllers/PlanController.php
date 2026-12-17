<?php

namespace App\Modules\Billing\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Billing\Requests\StorePlanRequest;
use App\Modules\Billing\Repositories\Contracts\PlanRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function __construct(
        private PlanRepositoryInterface $plans,
    ) {}

    /** Landing pública con planes activos. */
    public function index(): View
    {
        return view('billing.plans', [
            'plans' => $this->plans->activeOrdered(),
        ]);
    }

    /** Listado admin. */
    public function adminIndex(): View
    {
        return view('admin.plans.index', [
            'plans' => $this->plans->all(),
        ]);
    }

    public function store(StorePlanRequest $request): RedirectResponse
    {
        $this->plans->create($request->validated());

        return redirect()
            ->route('admin.plans.index')
            ->with('status', __('billing.plan_created'));
    }

    public function update(StorePlanRequest $request, string $id): RedirectResponse
    {
        $this->plans->update($id, $request->validated());

        return redirect()
            ->route('admin.plans.index')
            ->with('status', __('billing.plan_updated'));
    }

    public function destroy(string $id): RedirectResponse
    {
        $this->plans->delete($id);

        return redirect()
            ->route('admin.plans.index')
            ->with('status', __('billing.plan_deleted'));
    }
}