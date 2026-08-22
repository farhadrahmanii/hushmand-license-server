<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Installation extends Model
{
    protected $fillable = [
        'uuid', 'license_id', 'instance_id', 'domain', 'app_url', 'hostname',
        'ip', 'app_version', 'status', 'current_token_jti', 'activated_at',
        'last_seen_at', 'deactivated_at', 'metadata',
    ];

    protected function casts(): array
    {
        return [
            'activated_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'deactivated_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function displayDomain(): string
    {
        if (is_string($this->domain) && $this->domain !== '') {
            return $this->domain;
        }

        $host = parse_url((string) $this->app_url, PHP_URL_HOST);

        return is_string($host) ? $host : '';
    }

    public function license(): BelongsTo
    {
        return $this->belongsTo(License::class);
    }
}
