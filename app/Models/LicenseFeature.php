<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LicenseFeature extends Model
{
    public $timestamps = false;

    protected $fillable = ['license_id', 'feature_key'];
}
