<?php

namespace Tests\Unit\Models;

use App\Modules\Billing\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_plan_id_is_uuid(): void
    {
        $plan = Plan::factory()->create();

        $this->assertIsString($plan->id);
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/',
            $plan->id
        );
    }

    public function test_features_is_cast_to_array(): void
    {
        $plan = Plan::factory()->create([
            'features' => ['transactions', 'budgets'],
        ]);

        $this->assertIsArray($plan->features);
        $this->assertContains('transactions', $plan->features);
    }

    public function test_has_feature_returns_true_when_present(): void
    {
        $plan = Plan::factory()->create(['features' => ['transactions', 'budgets']]);

        $this->assertTrue($plan->hasFeature('transactions'));
        $this->assertTrue($plan->hasFeature('budgets'));
    }

    public function test_has_feature_returns_false_when_absent(): void
    {
        $plan = Plan::factory()->create(['features' => ['transactions']]);

        $this->assertFalse($plan->hasFeature('budgets'));
        $this->assertFalse($plan->hasFeature('bank_sync'));
    }

    public function test_is_free_returns_true_for_zero_price(): void
    {
        $plan = Plan::factory()->free()->create();

        $this->assertTrue($plan->isFree());
    }

    public function test_is_free_returns_false_for_paid_plan(): void
    {
        $plan = Plan::factory()->pro()->create();

        $this->assertFalse($plan->isFree());
    }

    public function test_active_scope_excludes_inactive_plans(): void
    {
        Plan::factory()->free()->create();
        Plan::factory()->inactive()->create(['code' => 'inactive_plan']);

        $active = Plan::active()->get();

        $this->assertCount(1, $active);
        $this->assertEquals('free', $active->first()->code);
    }

    public function test_ordered_scope_sorts_by_sort_order(): void
    {
        Plan::factory()->pro()->create();
        Plan::factory()->free()->create();

        $ordered = Plan::ordered()->get();

        $this->assertEquals('free', $ordered->first()->code);
        $this->assertEquals('pro', $ordered->last()->code);
    }
}