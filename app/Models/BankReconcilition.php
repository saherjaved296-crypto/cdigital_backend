<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankReconcilition extends Model
{
    use softDeletes;
    protected $guarded=[];

    //
    public function bank_reconcilation_payments(){
        return $this->hasMany(BankReconcilitionPayment::class);
    }
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('bank_name', 'like', '%' . $search . '%')
            ->orWhere('balance_books', 'like', '%' . $search . '%')
            ->orWhere('cheque_no', 'like', '%' . $search . '%');
        });
    }
   

   
}
