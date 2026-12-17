<?php

namespace App\Http\Middleware;

use App\Modules\Billing\Services\SubscriptionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePlanFeature
{
    public function __construct(
        private SubscriptionService $subscriptions,
    ) {}

    public function handle(Request $request, Closure $next, string $feature): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$this->subscriptions->hasFeature($user, $feature)) {
            abort(403, __('billing.feature_not_available'));
        }

        return $next($request);
    }
}