<?php

namespace Tests\Feature\Billing;

use App\Modules\Billing\Models\Plan;
use App\Modules\Billing\Repositories\Contracts\PlanRepositoryInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private PlanRepositoryInterface $repo;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repo = app(PlanRepositoryInterface::class);
    }

    public function test_interface_is_bound_to_eloquent_implementation(): void
    {
        $this->assertInstanceOf(
            \App\Modules\Billing\Repositories\EloquentPlanRepository::class,
            $this->repo
        );
    }

    public function test_create_persists_plan(): void
    {
        $plan = $this->repo->create([
            'code' => 'starter',
            'name_es' => 'Starter',
            'name_en' => 'Starter',
            'currency_code' => 'USD',
            'monthly_price' => 4.99,
            'yearly_price' => 49.99,
            'trial_days' => 7,
            'features' => ['transactions'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->assertInstanceOf(Plan::class, $plan);
        $this->assertEquals('starter', $plan->code);
        $this->assertDatabaseHas('plans', ['code' => 'starter']);
    }

    public function test_find_by_code_returns_plan(): void
    {
        Plan::factory()->free()->create();

        $plan = $this->repo->findByCode('free');

        $this->assertNotNull($plan);
        $this->assertEquals('free', $plan->code);
    }

    public function test_find_by_code_returns_null_for_nonexistent(): void
    {
        $this->assertNull($this->repo->findByCode('does-not-exist'));
    }

    public function test_active_ordered_returns_only_active_sorted(): void
    {
        Plan::factory()->pro()->create();
        Plan::factory()->free()->create();
        Plan::factory()->inactive()->create(['code' => 'hidden']);

        $plans = $this->repo->activeOrdered();

        $this->assertCount(2, $plans);
        $this->assertEquals('free', $plans->first()->code);
    }

    public function test_update_modifies_plan(): void
    {
        $plan = Plan::factory()->free()->create();

        $updated = $this->repo->update($plan->id, ['monthly_price' => 5.00]);

        $this->assertEquals(5.00, (float) $updated->monthly_price);
        $this->assertEquals($plan->id, $updated->id);
    }

    public function test_delete_soft_deletes_plan(): void
    {
        $plan = Plan::factory()->free()->create();

        $result = $this->repo->delete($plan->id);

        $this->assertTrue($result);
        $this->assertSoftDeleted('plans', ['id' => $plan->id]);
    }

    public function test_all_returns_every_non_deleted_plan(): void
    {
        Plan::factory()->free()->create();
        Plan::factory()->pro()->create();
        $deleted = Plan::factory()->create(['code' => 'gone']);
        $deleted->delete();

        $all = $this->repo->all();

        $this->assertCount(2, $all);
    }
}