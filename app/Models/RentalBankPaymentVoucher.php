<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class RentalBankPaymentVoucher extends Model
{
    use softDeletes;

    protected $guarded = [];

    protected $fillable = [
        'code',
        'number',
        'date',
        'cheque_number',
        'description',
        'total_amount',
        'tax_amount',
        'investor_expense',
        'cheque_amount',
        'status',
        'bank_account_id',
        'vendor_id',
        'created_by_id',
        'updated_by_id',
        'approved_by_id',
        'journal_voucher_id',
        'company_id',
    ];

    protected $casts = [
        'date' => 'date:Y-m-d',
        'total_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'cheque_amount' => 'decimal:2',
    ];

    protected $appends = [
        'selected',
    ];

    public function vendor()
    {
        return $this->belongsTo(CustomerAndVendor::class, 'vendor_id');
    }

    public function bank()
    {
        return $this->belongsTo(ChartOfAccount::class, 'bank_account_id');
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

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id', 'id');
    }

    public function installments()
    {
        return $this->hasMany(OperatingAgreementInstallment::class, 'rbpv_id', 'id');
    }

    public function attachment()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }

    public function getSelectedAttribute()
    {
        return $this->installments->map(function ($rental) {
            return $rental['id'];
        });
    }

    public function journalVoucher()
    {
        return $this->belongsTo(JournalVoucher::class);
    }

    protected static function booted()
    {
        $user = Auth::user();
        static::creating(function ($model) use ($user) {
            $model->company_id = $user?->company_id;
            $model->created_by_id = $user?->id;
            $model->approved_by_id = $model['status'] === 'POSTED' ? $user?->id : null;
        });

        static::updating(function ($model) use ($user) {
            $model->updated_by_id = $user?->id;
            $model->approved_by_id = $model['status'] === 'POSTED' ? $user?->id : null;
        });
    }
}
