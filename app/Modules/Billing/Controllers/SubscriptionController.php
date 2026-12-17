<?php

namespace App\Modules\Billing\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Billing\Requests\SubscribeRequest;
use App\Modules\Billing\Repositories\Contracts\SubscriptionRepositoryInterface;
use App\Modules\Billing\Services\SubscriptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function __construct(
        private SubscriptionService $subscriptions,
        private SubscriptionRepositoryInterface $repo,
    ) {}

    public function subscribe(SubscribeRequest $request): RedirectResponse
    {
        $this->subscriptions->subscribe(
            $request->user(),
            $request->input('plan_code'),
            $request->input('billing_cycle', 'monthly'),
        );

        return redirect()
            ->route('dashboard')
            ->with('status', __('billing.subscribed'));
    }

    public function cancel(Request $request): RedirectResponse
    {
        $subscription = $this->repo->findActiveForUser($request->user()->id);

        if ($subscription) {
            $this->subscriptions->cancel($subscription->id, 'user_requested');
        }

        return redirect()
            ->route('dashboard')
            ->with('status', __('billing.cancelled'));
    }

    public function current(): View
    {
        $subscription = $this->repo->findActiveForUser(auth()->id());

        return view('billing.current', [
            'subscription' => $subscription,
        ]);
    }
}