<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use App\Traits\Creator;
use App\Traits\Updator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class ChartOfAccount extends Model
{
    use CompanyFilterTrait, Creator, SoftDeletes, Updator;

    protected $guarded = [];

    protected $with = ['childAccounts', 'parent'];

    protected $cast = [
        'credit_limit' => 'float',
    ];

    public function parentAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id', 'id');
    }

    public function childAccounts()
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id', 'id');
    }

    public function parent()
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id', 'id')
            ->select('id', 'name', 'account_number', 'parent_id');
    }

    public function type()
    {
        return $this->belongsTo(Type::class, 'type_id', 'id');
    }

    public function nature()
    {
        return $this->belongsTo(Type::class, 'nature_id', 'id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function customerAndVendors()
    {
        return $this->hasOne(CustomerAndVendor::class, 'chart_of_account_id', 'id');
    }

    // public function bank_payment()
    // {
    //     return $this->hasOne(BankPayment::class, 'bank_account_id', 'id');
    // }

    public function accountCategory()
    {
        return $this->belongsTo(AccountCategory::class, 'account_category_id', 'id');
    }

    public function companyTax()
    {
        return $this->hasOne(Tax::class, 'company_tax_account_id', 'id');
    }

    public function vendorTax()
    {
        return $this->hasOne(Tax::class, 'vendor_tax_account_id', 'id');
    }

    public function purchaseVoucher()
    {
        return $this->hasMany(PurchaseVoucher::class, 'vendor_account_id', 'id');
    }

    public function asset()
    {
        return $this->hasMany(Asset::class, 'asset_account_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id', 'id');
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class, 'chart_of_account_id', 'id');
    }
}
