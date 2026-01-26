<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorDebitNote extends Model
{
    use CompanyFilterTrait,softDeletes;

    protected $guarded = [];

    //

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function vendorAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'vendor_account_id', 'id');
    }

    public function purchaseVoucher()
    {
        return $this->belongsTo(PurchaseVoucher::class, 'purchase_voucher_id', 'id');
    }

    public function vendorDebitNoteItems()
    {
        return $this->hasMany(VendorDebitNoteItem::class, 'vendor_debit_note_id', 'id');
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

    public function pvAdjustments(): MorphMany
    {
        return $this->morphMany(Adjustmentable::class, 'adjustmentsable');
    }

    public function attachment()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }

    public function transaction()
    {
        return $this->morphOne(Transaction::class, 'transactionable');
    }
}
