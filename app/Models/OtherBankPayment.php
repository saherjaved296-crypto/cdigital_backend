<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use App\Traits\HasDateFilter;
use App\Traits\HasStatusFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OtherBankPayment extends Model
{
    use CompanyFilterTrait, HasDateFilter, HasStatusFilter, softDeletes;

    protected $guarded = [];

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('cheque_number', 'like', '%'.$search.'%')
                ->orWhere('code', 'like', '%'.$search.'%');
        });
    }

    public function transaction()
    {
        return $this->morphOne(Transaction::class, 'transactionable');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function bank_account()
    {
        return $this->belongsTo(ChartOfAccount::class, 'bank_account_id', 'id')->where('type', 'DETAIL');
    }

    public function other_bank_payment_items()
    {
        return $this->hasMany(OtherBankPaymentItem::class, 'other_bank_payment_id', 'id');
    }

    public function approved_by()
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

    public function chequable()
    {
        return $this->morphOne(BankCheque::class, 'chequable');
    }

    public function attachment()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }

    public function projectable()
    {
        return $this->morphOne(Projectable::class, 'projectable');
    }

    public function purchaseRequisition()
    {
        return $this->belongsTo(PurchaseRequisition::class);
    }
}
