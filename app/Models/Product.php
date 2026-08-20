<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['slug', 'name'];

    public function plans(): HasMany
    {
        return $this->hasMany(Plan::class);
    }

    public function features(): HasMany
    {
        return $this->hasMany(ProductFeature::class);
    }
}
