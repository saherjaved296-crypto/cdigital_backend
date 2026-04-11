<?php

namespace App\Models;

use App\Traits\HasDateFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasDateFilter, softDeletes;

    protected $guarded = [];

    public function transactionable(): MorphTo
    {
        return $this->morphTo();
    }

    public function transaction_detail()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function debitedTransactions()
    {
        return $this->hasMany(TransactionDetail::class)->whereType('DEBIT');
    }

    public function creditedTransactions()
    {
        return $this->hasMany(TransactionDetail::class)->whereType('CREDIT');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    protected static function booted()
    {
        static::creating(function ($transaction) {
            $transaction->created_by_id = auth()->user()->id;
            $transaction->updated_by_id = auth()->user()->id;
        });
    }
}
