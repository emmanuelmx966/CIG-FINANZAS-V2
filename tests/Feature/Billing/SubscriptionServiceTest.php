<?php

namespace Tests\Feature\Billing;

use App\Models\User;
use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\SubscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SubscriptionServiceTest extends TestCase
{
    use RefreshDatabase;

    private SubscriptionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(SubscriptionService::class);
    }

    public function test_subscribe_creates_active_subscription_for_free_plan(): void
    {
        Plan::factory()->free()->create();
        $user = User::factory()->create();

        $sub = $this->service->subscribe($user, 'free', 'monthly');

        $this->assertEquals('active', $sub->status);
        $this->assertNull($sub->trial_ends_at);
        $this->assertEquals($user->id, $sub->user_id);
        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $user->id,
            'status' => 'active',
        ]);
    }

    public function test_subscribe_creates_trialing_subscription_for_paid_plan(): void
    {
        Plan::factory()->pro()->create();
        $user = User::factory()->create();

        $sub = $this->service->subscribe($user, 'pro', 'monthly');

        $this->assertEquals('trialing', $sub->status);
        $this->assertNotNull($sub->trial_ends_at);
        $this->assertTrue($sub->trial_ends_at->isFuture());
        $this->assertTrue($sub->isTrialing());
    }

    public function test_subscribe_throws_for_nonexistent_plan(): void
    {
        $user = User::factory()->create();

        $this->expectException(ValidationException::class);

        $this->service->subscribe($user, 'ghost', 'monthly');
    }

    public function test_subscribe_throws_for_inactive_plan(): void
    {
        Plan::factory()->inactive()->create(['code' => 'hidden']);
        $user = User::factory()->create();

        $this->expectException(ValidationException::class);

        $this->service->subscribe($user, 'hidden', 'monthly');
    }

    public function test_subscribe_throws_for_invalid_billing_cycle(): void
    {
        Plan::factory()->free()->create();
        $user = User::factory()->create();

        $this->expectException(ValidationException::class);

        $this->service->subscribe($user, 'free', 'weekly');
    }

    public function test_subscribe_cancels_existing_active_subscription(): void
    {
        Plan::factory()->free()->create();
        Plan::factory()->pro()->create();
        $user = User::factory()->create();

        $first = $this->service->subscribe($user, 'free', 'monthly');
        $second = $this->service->subscribe($user, 'pro', 'monthly');

        $this->assertEquals('cancelled', $first->fresh()->status);
        $this->assertEquals('trialing', $second->status);
    }

    public function test_cancel_marks_subscription_as_cancelled(): void
    {
        Plan::factory()->free()->create();
        $user = User::factory()->create();
        $sub = $this->service->subscribe($user, 'free', 'monthly');

        $cancelled = $this->service->cancel($sub->id, 'testing');

        $this->assertEquals('cancelled', $cancelled->status);
        $this->assertNotNull($cancelled->cancelled_at);
        $this->assertEquals('testing', $cancelled->cancellation_reason);
    }

    public function test_active_plan_for_returns_null_when_no_subscription(): void
    {
        $user = User::factory()->create();

        $this->assertNull($this->service->activePlanFor($user));
    }

    public function test_active_plan_for_returns_plan_when_active(): void
    {
        Plan::factory()->free()->create();
        $user = User::factory()->create();
        $this->service->subscribe($user, 'free', 'monthly');

        $plan = $this->service->activePlanFor($user);

        $this->assertNotNull($plan);
        $this->assertEquals('free', $plan->code);
    }

    public function test_has_feature_returns_true_when_plan_includes_it(): void
    {
        Plan::factory()->free()->create();
        $user = User::factory()->create();
        $this->service->subscribe($user, 'free', 'monthly');

        $this->assertTrue($this->service->hasFeature($user, 'transactions'));
    }

    public function test_has_feature_returns_false_when_plan_excludes_it(): void
    {
        Plan::factory()->free()->create();
        $user = User::factory()->create();
        $this->service->subscribe($user, 'free', 'monthly');

        $this->assertFalse($this->service->hasFeature($user, 'bank_sync'));
    }

    public function test_has_feature_falls_back_to_free_plan_when_no_subscription(): void
    {
        Plan::factory()->free()->create();
        $user = User::factory()->create();

        $this->assertTrue($this->service->hasFeature($user, 'transactions'));
        $this->assertFalse($this->service->hasFeature($user, 'bank_sync'));
    }

    public function test_has_feature_returns_false_when_no_free_plan_and_no_subscription(): void
    {
        $user = User::factory()->create();

        $this->assertFalse($this->service->hasFeature($user, 'transactions'));
    }
}