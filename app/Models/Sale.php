<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\CompanyFilterTrait;
use App\Traits\HasDateFilter;
use Illuminate\Support\Facades\DB;

class Sale extends Model
{
    use softDeletes, CompanyFilterTrait, HasDateFilter;

    protected $guarded=[];

    public function transaction(){
        return $this->morphOne(Transaction::class,'transactionable');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_id', 'id');
    }

    public function approved_by(){
        return $this->belongsTo(User::class, 'approved_by_id', 'id');
    }

    public function saleTaxes(){
        return $this->hasMany(SaleTax::class,'sale_id','id');
    }

    public function saleAdjustments(){
        return $this->hasMany(SaleAdjustment::class,'sale_invoice_id','id');
    }

    public function customer(){
        return $this->belongsTo(CustomerAndVendor::class,'customer_id','id');
    }

    public function saleCustomerBankReceipts(){
        return $this->hasMany(SaleCustomerBankReceipt::class, 'sale_invoice_id', 'id');
    }

    public function saleChartOfAccount(){
        return $this->belongsTo(ChartOfAccount::class,'sale_account_id','id');
    }

    public function creditNotes(){
        return $this->hasMany(CustomerCreditNote::class, 'sale_id');
    }

    public function attachment(){
        return $this->morphOne(Image::class,'imageable');
    }
    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }

    public function projectable()
    {
        return $this->morphOne(Projectable::class, 'projectable');
    }
}
