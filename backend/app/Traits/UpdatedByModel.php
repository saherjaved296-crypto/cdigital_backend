<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait UpdatedByModel
{
    /**
     * Boot the CreatedByTrait for the model.
     *
     * @return void
     */
    protected static function bootUpdatedByModel()
    {
        static::updating(function ($model) {
            $model->updated_by_id = Auth::id();
        });
    }
}
