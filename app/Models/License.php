<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class License extends Model
{
    protected $fillable = [
        'uuid', 'customer_id', 'product_id', 'plan_id', 'key_prefix', 'key_hash',
        'status', 'term', 'starts_at', 'expires_at', 'max_activations', 'max_users',
        'max_domains', 'bind_domain', 'metadata', 'suspended_at', 'revoked_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'bind_domain' => 'boolean',
            'metadata' => 'array',
            'suspended_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function features(): HasMany
    {
        return $this->hasMany(LicenseFeature::class);
    }

    public function installations(): HasMany
    {
        return $this->hasMany(Installation::class);
    }

    public function statusEvents(): HasMany
    {
        return $this->hasMany(LicenseStatusEvent::class)->orderByDesc('id');
    }
}
