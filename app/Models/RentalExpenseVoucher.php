<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RentalExpenseVoucher extends Model
{
    use softDeletes;

    protected $guarded = [];

    protected $casts = [
        'date' => 'date',
    ];

    protected $fillable = [
        'company_id',
        'date',
        'period',
        'code',
        'number',
        'status',
        'total_amount',
        'created_by_id',
        'updated_by_id',
        'approved_by_id',
    ];

    public function installments()
    {
        return $this->hasMany(RentalExpenseVoucher::class, 'rental_expense_voucher_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id', 'id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by_id', 'id');
    }
}
