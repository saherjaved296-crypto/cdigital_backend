<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class BankCheque extends Model
{
    use softDeletes,CompanyFilterTrait;
    protected $guarded=[];

    //

    public function bankAccount()
    {
        return $this->belongsTo('App\Models\ChartOfAccount', 'bank_account_id');
    }

    public function chequable()
    {
        return $this->morphTo();
    }

    #[Scope]
    public function withBalance(Builder $query, int $bankAccountId)
    {
        return $query
            ->where('bank_account_id', $bankAccountId)
            ->selectRaw('
                SUM(CASE WHEN type = "DEBIT" THEN cheque_amount ELSE 0 END)
              - SUM(CASE WHEN type = "CREDIT" THEN cheque_amount ELSE 0 END)
              AS balance
            ');
    }
}
