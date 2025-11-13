<?php

namespace App\Traits;

trait HasStatusFilter
{
    public function scopeStatus($query, $status)
    {
        return $query->whereStatus($status);
    }

    public function scopePosted($query)
    {
        return $query->whereStatus('POSTED');
    }
}
