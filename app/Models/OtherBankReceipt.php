<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\CompanyFilterTrait;
class OtherBankReceipt extends Model
{
    use softDeletes,CompanyFilterTrait;
    protected $guarded=[];

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('cheque_number', 'like', '%' . $search . '%')
            ->orWhere('code', 'like', '%' . $search . '%');
        });
    }
    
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
    public function bankAccount(){
        return $this->belongsTo(ChartOfAccount::class,'bank_account_id','id');
    }
    public function otherBankReceiptItems()
    {
        return $this->hasMany(OtherBankReceiptItem::class,'other_bank_receipt_id','id');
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
    public function attachment(){
        return $this->morphOne(Image::class,'imageable');
    }
    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }
}
