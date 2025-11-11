<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleCustomerBankReceipt extends Model
{
    use softDeletes;
    protected $guarded=[];

    protected $cast = [
        'amount'=>'decimal:2'
    ];

    public function saleCustomerBankReceiptTaxes()
    {
        return $this->hasMany(SaleCustomerBankReceiptTax::class,'sale_cbr_id','id');
    }

    public function customerBankReceipt(){
        return $this->belongsTo(CustomerBankReceipt::class);
    }

    public function saleInvoice()
    {
        return $this->belongsTo(Sale::class,'sale_invoice_id','id');
    }


}
