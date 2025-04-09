<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerCreditNoteItem extends Model
{
    use softDeletes;
    protected $guarded=[];

    //

    public function customerCreditNote()
    {
        return $this->belongsTo(CustomerCreditNote::class,'customer_credit_note_id','id');
    }
    public function saleItem()
    {
        return $this->belongsTo(SaleItem::class,'sale_item_id','id');
    }
    public function createdBy()
    {
        return $this->belongsTo(User::class,'created_by_id','id');
    }
    public function updatedBy()
    {
        return $this->belongsTo(User::class,'updated_by_id','id');
    }
}
