<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'description',
        'image',
        'category'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($gallery) {
            $gallery->slug = Str::slug($gallery->title);
        });

        static::updating(function ($gallery) {
            $gallery->slug = Str::slug($gallery->title);
        });
    }
}