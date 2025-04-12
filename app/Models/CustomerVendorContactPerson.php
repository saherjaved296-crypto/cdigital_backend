<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerVendorContactPerson extends Model
{
    use softDeletes;
    protected $guarded=[];

    protected $table = 'customer_vendor_contact_persons';

    //
}
