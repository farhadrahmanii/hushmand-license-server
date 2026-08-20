<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = ['uuid', 'name', 'email', 'company_name', 'notes', 'status'];

    public function licenses(): HasMany
    {
        return $this->hasMany(License::class);
    }
}
