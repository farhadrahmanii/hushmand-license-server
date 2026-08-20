<?php

namespace App\Console\Commands;

use App\Models\Plan;
use App\Models\PlanFeature;
use App\Models\Product;
use App\Models\ProductFeature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class LicenseSeedCatalogCommand extends Command
{
    protected $signature = 'license:catalog:seed';

    protected $description = 'Seed Hushmand ERP product, features, and default plans';

    public function handle(): int
    {
        $features = [
            'administration' => 'Administration',
            'hr' => 'Human resources',
            'procurement' => 'Procurement',
            'stock' => 'Stock / assets',
            'reception' => 'Reception',
            'liaison' => 'Liaison',
            'office' => 'Office extras',
            'projects' => 'Projects / tasks',
            'mining' => 'Mining',
            'finance' => 'Finance',
            'reports' => 'Reports',
            'sb_contract' => 'S/B contracts',
        ];

        $product = Product::query()->firstOrCreate(
            ['slug' => 'hushmand-erp'],
            ['name' => 'Hushmand ERP'],
        );

        foreach ($features as $key => $name) {
            ProductFeature::query()->firstOrCreate(
                ['product_id' => $product->id, 'feature_key' => $key],
                ['name' => $name],
            );
        }

        $plans = [
            ['slug' => 'trial', 'name' => 'Trial', 'term' => 'trial', 'duration_days' => 14, 'max_activations' => 1],
            ['slug' => 'yearly', 'name' => 'Yearly', 'term' => 'yearly', 'duration_days' => 365, 'max_activations' => 1],
            ['slug' => 'enterprise', 'name' => 'Enterprise', 'term' => 'enterprise', 'duration_days' => null, 'max_activations' => 3],
        ];

        foreach ($plans as $planData) {
            $plan = Plan::query()->firstOrCreate(
                ['product_id' => $product->id, 'slug' => $planData['slug']],
                [
                    'uuid' => (string) Str::uuid(),
                    'name' => $planData['name'],
                    'term' => $planData['term'],
                    'duration_days' => $planData['duration_days'],
                    'max_activations' => $planData['max_activations'],
                    'is_active' => true,
                ],
            );

            foreach (array_keys($features) as $key) {
                PlanFeature::query()->firstOrCreate([
                    'plan_id' => $plan->id,
                    'feature_key' => $key,
                ]);
            }
        }

        $this->info('Catalog seeded.');

        return self::SUCCESS;
    }
}
