<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use App\Traits\HasDateFilter;
use App\Traits\HasStatusFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorBankPayment extends Model
{
    use CompanyFilterTrait, HasDateFilter, HasStatusFilter, softDeletes;

    protected $guarded = [];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_id', 'id');
    }

    public function approved_by()
    {
        return $this->belongsTo(User::class, 'approved_by_id', 'id');
    }

    public function pvVbpvs()
    {
        return $this->hasMany(PvVbpv::class, 'vendor_bank_payment_id', 'id');
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'vendor_account_id', 'id');
    }

    public function bankChartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'bank_account_id', 'id');
    }

    public function chequable()
    {
        return $this->morphOne(BankCheque::class, 'chequable');
    }

    public function transaction()
    {
        return $this->morphOne(Transaction::class, 'transactionable');
    }

    public function lessTaxChartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'less_tax_account_id', 'id');
    }

    public function vbpvTaxes()
    {
        return $this->hasMany(VbpvTax::class, 'vendor_bank_payment_id', 'id');
    }

    public function pvAdjustments(): MorphToMany
    {
        return $this->morphToMany(Adjustmentable::class, 'adjustmentsable');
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
