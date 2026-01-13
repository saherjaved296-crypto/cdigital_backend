<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use App\Traits\HasDateFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class OperatingAgreement extends Model
{
    use CompanyFilterTrait, HasDateFilter, softDeletes;

    protected $guarded = [];

    protected $fillable = [
        'code',
        'number',
        'date',
        'reference_number',
        'description',
        'total_amount',
        'installment_amount',
        'security_amount',
        'installments',
        'first_installment_date',
        'payment_type',
        'status',
        'agreement_status',
        'company_id',
        'schedule_version',
        'account_category_id',
        'vendor_account_id',
        'created_by_id',
        'updated_by_id',
        'approved_by_id',
    ];

    protected $casts = [
        'date' => 'date:d-m-Y',
        'first_installment_date' => 'date:d-m-Y',
    ];

    protected $appends = ['can_be_rescheduled'];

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

    public function rentals()
    {
        return $this->hasMany(OperatingAgreementInstallment::class);
    }

    public function vendor()
    {
        return $this->belongsTo(ChartOfAccount::class, 'vendor_account_id', 'id');
    }

    public function account_category()
    {
        return $this->belongsTo(AccountCategory::class, 'account_category_id', 'id');
    }

    public function getCanBeRescheduledAttribute()
    {
        return ! $this->rentals()->whereStatus('POSTED')->first();
    }

    public function attachment()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->company_id = Auth::check() ? Auth::user()->company_id : null;
            $model->created_by_id = Auth::check() ? Auth::id() : null;
        });

        static::deleting(function ($parent) {
            if ($parent->isForceDeleting()) {
                $parent->installments()->forceDelete();
            } else {
                $parent->installments()->delete();
            }
        });

        static::restoring(function ($parent) {
            $parent->installments()->withTrashed()->restore();
        });
    }
}
