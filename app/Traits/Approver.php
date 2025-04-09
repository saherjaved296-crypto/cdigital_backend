<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait Approver
{
    //
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class,'approved_by_id','id');
    }
}
