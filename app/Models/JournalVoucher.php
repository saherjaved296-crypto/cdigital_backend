<?php

namespace App\Models;

use App\Traits\Approver;
use App\Traits\CompanyFilterTrait;
use App\Traits\Creator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JournalVoucher extends Model
{
    //
    use Approver,CompanyFilterTrait,Creator,SoftDeletes;

    protected $guarded = [];

    public function transaction()
    {
        return $this->morphOne(Transaction::class, 'transactionable');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function journalVoucherItems()
    {
        return $this->hasMany(JournalVoucherItem::class, 'journal_voucher_id', 'id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id', 'id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id', 'id');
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
}
