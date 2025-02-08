<?php
// app/Scopes/AuthUserScopeTrait.php

namespace App\Traits;


use App\Scopes\ActiveScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Database\Eloquent\Builder;

trait ScopeTrait
{
    protected static function booted()
    {
        // dd("here");
        static::addGlobalScope(new ActiveScope);
    }
}
