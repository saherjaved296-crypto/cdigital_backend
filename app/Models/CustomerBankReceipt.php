<?php

namespace App\Models;

use App\Models\Company;
use App\Models\ChartOfAccount;
use App\Models\CustomerAndVendor;
use App\Models\CustomerBankReceiptItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\CompanyFilterTrait;
use App\Traits\HasStatusFilter;

class CustomerBankReceipt extends Model
{
    use softDeletes, CompanyFilterTrait, HasStatusFilter;

    protected $guarded=[];

    public function chequable(){
        return $this->morphOne(BankCheque::class, 'chequable');
    }

    public function transaction(){
        return $this->morphOne(Transaction::class,'transactionable');
    }
    public function company()
    {
        return $this->belongsTo(Company::class,'company_id','id');
    }

    public function customer(){
        return $this->belongsTo(CustomerAndVendor::class,'customer_id','id');
    }

    public function bankAccount(){
        return $this->belongsTo(ChartOfAccount::class,'bank_account_id','id');
    }

    public function customerBankReceiptItems()
    {
        return $this->hasMany(CustomerBankReceiptItem::class,'customer_bank_receipt_id','id');
    }
    public function customerBankReceiptTaxes()
    {
        return $this->hasMany(CustomerBankReceiptTax::class,'customer_bank_receipt_id','id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class,'approved_by_id','id');
    }
    public function createdBy()
    {
        return $this->belongsTo(User::class,'created_by_id','id');
    }
    public function updatedBy()
    {
        return $this->belongsTo(User::class,'updated_by_id','id');
    }

    public function saleCustomerBankReceipts()
    {
        return $this->hasMany(SaleCustomerBankReceipt::class,'customer_bank_receipt_id','id');
    }

    public function totalSaleTaxes()
    {
        return $this->hasMany(TotalSaleTax::class,'customer_bank_receipt_id','id');
    }

    public function bankChartOfAccount(){
        return $this->belongsTo(ChartOfAccount::class,'bank_account_id','id');
    }
    public function attachment(){
        return $this->morphOne(Image::class,'imageable');
    }
    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }
}
