<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait Ownership
{
    public static function bootOwnership()
    {
        static::creating(function ($model) {
            $model->owner_id = owner_id();
        });
    }
}
