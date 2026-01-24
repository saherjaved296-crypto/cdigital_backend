<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseVoucherItem extends Model
{
    use softDeletes;

    protected $guarded = [];

    public function purchaseVoucher()
    {
        return $this->belongsTo(PurchaseVoucher::class, 'purchase_voucher_id', 'id');
    }

    public function account()
    {
        return $this->belongsTo(ChartOfAccount::class, 'account_id', 'id')->where('type', 'DETAIL');
    }

    public function extensionable()
    {
        return $this->morphMany(Extensionable::class, 'extensionable');
    }

    public function voucher()
    {
        return $this->belongsTo(PurchaseVoucher::class, 'purchase_voucher_id', 'id');
    }
}
