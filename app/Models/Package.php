<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Package extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'price',
        'duration',
        'includes',
        'excludes',
        'itinerary',
        'image'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($package) {
            $package->slug = Str::slug($package->title);
        });

        static::updating(function ($package) {
            $package->slug = Str::slug($package->title);
        });
    }
}