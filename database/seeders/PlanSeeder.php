<?php

namespace Database\Seeders;

use App\Modules\Billing\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'code' => 'free',
                'name_es' => 'Gratis',
                'name_en' => 'Free',
                'description_es' => 'Plan gratuito con funcionalidades básicas.',
                'description_en' => 'Free plan with basic features.',
                'currency_code' => 'USD',
                'monthly_price' => 0,
                'yearly_price' => 0,
                'trial_days' => 0,
                'features' => ['transactions', 'basic_reports'],
                'max_accounts' => 2,
                'max_transactions_month' => 100,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'pro',
                'name_es' => 'Pro',
                'name_en' => 'Pro',
                'description_es' => 'Para usuarios avanzados.',
                'description_en' => 'For advanced users.',
                'currency_code' => 'USD',
                'monthly_price' => 9.9900,
                'yearly_price' => 99.0000,
                'trial_days' => 14,
                'features' => ['transactions', 'budgets', 'goals', 'basic_reports', 'custom_categories'],
                'max_accounts' => 10,
                'max_transactions_month' => 2000,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'code' => 'premium',
                'name_es' => 'Premium',
                'name_en' => 'Premium',
                'description_es' => 'Sin límites.',
                'description_en' => 'No limits.',
                'currency_code' => 'USD',
                'monthly_price' => 29.9900,
                'yearly_price' => 299.0000,
                'trial_days' => 30,
                'features' => ['transactions', 'budgets', 'goals', 'reports', 'advanced_reports', 'custom_categories', 'bank_sync', 'api_access'],
                'max_accounts' => null,
                'max_transactions_month' => null,
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['code' => $plan['code']],
                $plan,
            );
        }
    }
}