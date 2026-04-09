<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransactionDetail extends Model
{
    use softDeletes;

    protected $guarded = [];

    //
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

    protected static function booted()
    {
        static::creating(function ($transaction) {
            $transaction->created_by_id = auth()->user()->id;
            $transaction->updated_by_id = auth()->user()->id;
        });
    }
}
