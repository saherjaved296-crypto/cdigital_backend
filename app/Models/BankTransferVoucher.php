<?php

namespace App\Models;

use App\Traits\Approver;
use App\Traits\CompanyFilterTrait;
use App\Traits\Creator;
use App\Traits\HasDateFilter;
use App\Traits\HasStatusFilter;
use App\Traits\Updator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankTransferVoucher extends Model
{
    use Approver, CompanyFilterTrait, Creator, HasDateFilter, HasStatusFilter, softDeletes, Updator;

    protected $with = ['creator', 'approver'];

    protected $guarded = [];

    public function bankTransferVoucherItems()
    {
        return $this->hasMany(BankTransferVoucherItem::class, 'bank_transfer_voucher_id', 'id');
    }

    public function transaction()
    {
        return $this->morphOne(Transaction::class, 'transactionable');
    }

    public function attachment()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id', 'id');
    }
}
