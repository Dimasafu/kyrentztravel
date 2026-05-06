<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    public function images()
{
    return $this->hasMany(PackageImage::class);
}
}
