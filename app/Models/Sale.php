<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use softDeletes;
    protected $guarded=[];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_id', 'id');
    }

    public function approved_by(){
        return $this->belongsTo(User::class, 'approved_by_id', 'id');
    }

    public function saleItems(){
        return $this->hasMany(SaleItem::class);
    }

    public function customer(){
        return $this->belongsTo(CustomerAndVendor::class,'customer_id','id');
    }

    public function otherSalesChartOfAccount(){
        return $this->belongsTo(ChartOfAccount::class,'other_sale_account_id','id');
    }
}
