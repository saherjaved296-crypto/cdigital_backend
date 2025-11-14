<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use App\Traits\HasDateFilter;
use App\Traits\HasStatusFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerRefundVoucher extends Model
{
    use CompanyFilterTrait, HasDateFilter, HasStatusFilter, softDeletes;

    protected $guarded = [];

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(CustomerAndVendor::class, 'customer_id', 'id');
    }

    public function chequable()
    {
        return $this->morphOne(BankCheque::class, 'chequable');
    }

    public function bankAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'bank_account_id', 'id');
    }

    public function customerBankReceipt()
    {
        return $this->belongsTo(CustomerBankReceipt::class, 'customer_bank_receipt_id', 'id');
    }

    public function transaction()
    {
        return $this->morphOne(Transaction::class, 'transactionable');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id', 'id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id', 'id');
    }

    public function attachment()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }
}
