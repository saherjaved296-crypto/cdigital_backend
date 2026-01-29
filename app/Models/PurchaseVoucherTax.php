<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;

class PurchaseVoucherTax extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function tax()
    {
        return $this->belongsTo(Tax::class, 'tax_id','id');
    }

    public function purchaseVoucher(){
        return $this->belongsTo(PurchaseVoucher::class, 'purchase_voucher_id', 'id');
    }

    public function PaidVbpvItems(): HasMany
    {
        return $this->hasMany(PvVbpvTax::class, 'purchase_voucher_tax_id', 'id');
    }
}
