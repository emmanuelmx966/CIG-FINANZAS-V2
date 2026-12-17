<?php

namespace Tests\Feature\Billing;

use App\Models\User;
use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Services\SubscriptionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class EnsurePlanFeatureMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'auth', 'plan.feature:transactions'])
            ->get('/_test/feature/transactions', fn () => response('OK', 200));

        Route::middleware(['web', 'auth', 'plan.feature:bank_sync'])
            ->get('/_test/feature/bank_sync', fn () => response('OK', 200));
    }

    public function test_redirects_unauthenticated_user_to_login(): void
    {
        Plan::factory()->free()->create();

        $response = $this->get('/_test/feature/transactions');

        $response->assertRedirect(route('login'));
    }

    public function test_allows_user_with_feature_in_active_plan(): void
    {
        Plan::factory()->free()->create();
        $user = User::factory()->create();
        app(SubscriptionService::class)->subscribe($user, 'free', 'monthly');

        $response = $this->actingAs($user)->get('/_test/feature/transactions');

        $response->assertStatus(200);
        $response->assertSee('OK');
    }

    public function test_denies_user_without_feature_in_active_plan(): void
    {
        Plan::factory()->free()->create();
        $user = User::factory()->create();
        app(SubscriptionService::class)->subscribe($user, 'free', 'monthly');

        $response = $this->actingAs($user)->get('/_test/feature/bank_sync');

        $response->assertStatus(403);
    }

    public function test_falls_back_to_free_plan_when_no_subscription(): void
    {
        Plan::factory()->free()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/_test/feature/transactions');

        $response->assertStatus(200);
    }

    public function test_denies_when_no_free_plan_and_no_subscription(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/_test/feature/transactions');

        $response->assertStatus(403);
    }
}