<?php
/**
 * Created by PhpStorm.
 * User: cdigital
 * Date: 01/12/2022
 * Time: 3:09 PM
 */

namespace App\Traits;


use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait Updator
{
    public function updator(): BelongsTo
    {
        return $this->belongsTo(User::class,'updated_by_id','id');
    }
}