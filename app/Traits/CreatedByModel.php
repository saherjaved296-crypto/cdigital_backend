<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait CreatedByModel
{
    /**
     * Boot the CreatedByTrait for the model.
     *
     * @return void
     */
    protected static function bootCreatedByModel()
    {
        static::creating(function ($model) {
            $model->created_by_id = Auth::id();
        });
    }
}
