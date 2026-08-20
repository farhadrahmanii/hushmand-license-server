<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValidationEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'license_id', 'installation_id', 'instance_id', 'request_id',
        'event_type', 'result', 'reason_code', 'domain', 'ip', 'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }
}
