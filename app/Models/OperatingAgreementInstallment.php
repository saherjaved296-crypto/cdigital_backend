<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OperatingAgreementInstallment extends Model
{
    use softDeletes;

    protected $guarded = [];

    protected $fillable = [
        'installment_no',
        'days',
        'due_date',
        'period',
        'total_agreement_amount',
        'installment_amount',
        'tax_amount',
        'net_payable',
        'status',
        'payment_type',     // Monthly, Quarterly, Six Monthly and Yearly
        'agreement_id',
        'created_by_id',
        'updated_by_id',
        'approved_by_id',
        'rental_expense_voucher_id',
        'journal_voucher_id',
        'operating_agreement_id',
        'rbpv_id',
    ];

    public function agreement()
    {
        return $this->belongsTo(OperatingAgreement::class, 'operating_agreement_id');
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

    public function journalVoucher()
    {
        return $this->belongsTo(JournalVoucher::class);
    }
}
