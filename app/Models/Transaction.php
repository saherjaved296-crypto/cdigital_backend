<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use softDeletes;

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
}
