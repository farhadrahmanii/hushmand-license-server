<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\License;
use App\Models\LicenseFeature;
use App\Models\Plan;
use Illuminate\Support\Str;
use InvalidArgumentException;

class LicenseIssuer
{
    /**
     * @return array{customer: Customer, license: License, raw_key: string}
     */
    public function issue(string $customerName, string $email, string $planSlug): array
    {
        $plan = Plan::query()->where('slug', $planSlug)->where('is_active', true)->first();
        if ($plan === null) {
            throw new InvalidArgumentException('Unknown or inactive plan. Seed the catalog first.');
        }

        $customer = Customer::query()->firstOrCreate(
            ['email' => $email],
            [
                'uuid' => (string) Str::uuid(),
                'name' => $customerName,
                'status' => 'active',
            ],
        );

        if ($customer->name !== $customerName) {
            $customer->name = $customerName;
            $customer->save();
        }

        $rawKey = $this->generateKey();
        $starts = now();
        $expires = $plan->duration_days ? $starts->copy()->addDays((int) $plan->duration_days) : null;

        $license = License::query()->create([
            'uuid' => (string) Str::uuid(),
            'customer_id' => $customer->id,
            'product_id' => $plan->product_id,
            'plan_id' => $plan->id,
            'key_prefix' => substr($rawKey, 0, 7),
            'key_hash' => hash('sha256', $rawKey),
            'status' => 'active',
            'term' => $plan->term,
            'starts_at' => $starts,
            'expires_at' => $expires,
            'max_activations' => $plan->max_activations,
            'max_users' => $plan->max_users,
            'max_domains' => $plan->max_domains,
            'bind_domain' => false,
        ]);

        foreach ($plan->features()->pluck('feature_key') as $feature) {
            LicenseFeature::query()->create([
                'license_id' => $license->id,
                'feature_key' => $feature,
            ]);
        }

        return [
            'customer' => $customer,
            'license' => $license,
            'raw_key' => $rawKey,
        ];
    }

    public function generateKey(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $groups = [];
        for ($g = 0; $g < 4; $g++) {
            $chunk = '';
            for ($i = 0; $i < 4; $i++) {
                $chunk .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            $groups[] = $chunk;
        }

        return 'HS-'.implode('-', $groups);
    }
}
