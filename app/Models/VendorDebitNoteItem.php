<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorDebitNoteItem extends Model
{
    use softDeletes;
    protected $guarded=[];

    //

    public function vendorDebitNote()
    {
        return $this->belongsTo(VendorDebitNote::class, 'vendor_debit_note_id', 'id');
    }
    public function purchaseVoucherItem()
    {
        return $this->belongsTo(PurchaseVoucherItem::class, 'purchase_voucher_item_id', 'id');
    }
    public function categoryAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'chart_of_account_id', 'id');
    }
}
