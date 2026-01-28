<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class PvVbpvTax extends Model
{
    use softDeletes;
    protected $guarded=[];

    //

    public function pvVbpv()
    {
        return $this->belongsTo(PvVbpv::class,'pv_vbpv_id','id');
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class, 'tax_id','id');
    }

    public function purchaseVoucherTax(){
        return $this->belongsTo(PurchaseVoucherTax::class, 'purchase_voucher_tax_id', 'id');
    }


    public function syncPurchaseVoucherTax()
    {

        $this->load('purchaseVoucherTax');
        $tax = $this->purchaseVoucherTax;
        if (! $tax) {
            return;
        }

        $tax->updateQuietly([
            'paid_amount' => $tax->paidVbpvItems()->sum('amount'),
        ]);
    }
}
