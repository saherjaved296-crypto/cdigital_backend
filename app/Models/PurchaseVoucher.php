<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseVoucher extends Model
{
    use CompanyFilterTrait,softDeletes;

    protected $guarded = [];

    protected $casts = [
        'paid_amount' => 'decimal:2',
        'paid_debit_note_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
    ];

    public function transaction()
    {
        return $this->morphOne(Transaction::class, 'transactionable');
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function purchaseVoucherItems()
    {
        return $this->hasMany(PurchaseVoucherItem::class);
    }

    public function purchaseVoucherTaxes()
    {
        return $this->hasMany(PurchaseVoucherTax::class, 'purchase_voucher_id', 'id');
    }

    public function vendor()
    {
        return $this->belongsTo(ChartOfAccount::class, 'vendor_account_id', 'id');
    }

    public function debitNotes()
    {
        return $this->hasMany(VendorDebitNote::class, 'purchase_voucher_id', 'id');
    }

    public function dnAdjustments(): MorphToMany
    {
        return $this->morphedByMany(VendorDebitNote::class, 'adjustmentable')->withPivot('amount');
    }

    public function vbpvAdjustments(): MorphToMany
    {
        return $this->morphedByMany(VendorBankPayment::class, 'adjustmentable')->withPivot('amount');
    }

    public function postedBy()
    {
        return $this->belongsTo(User::class, 'posted_by_id', 'id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by_id', 'id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id', 'id');
    }

    public function attachment()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }

    public function projectable()
    {
        return $this->morphOne(Projectable::class, 'projectable');
    }

    public function pvVbpvs()
    {
        return $this->hasMany(PvVbpv::class, 'purchase_voucher_id', 'id');
    }

    public function scopeWithTotalPaidAndRemaining($query)
    {
        $vendorBankPaymentType = addslashes(VendorBankPayment::class);

        return $query->selectRaw("
        purchase_vouchers.*,

        (
            COALESCE(
                (SELECT SUM(amount)
                 FROM pv_vbpvs
                 WHERE pv_vbpvs.purchase_voucher_id = purchase_vouchers.id),
                0
            )
            +
            COALESCE(
                (SELECT SUM(total_amount)
                 FROM vendor_debit_notes
                 WHERE vendor_debit_notes.purchase_voucher_id = purchase_vouchers.id
                   AND vendor_debit_notes.status = 'POSTED'),
                0
            )
            +
            COALESCE(
                (SELECT SUM(amount)
                 FROM adjustmentables
                 WHERE adjustmentables.purchase_voucher_id = purchase_vouchers.id
                   AND adjustmentables.adjustmentable_type = '{$vendorBankPaymentType}'
                ),
                0
            )
        ) AS total_paid,

        (
            purchase_vouchers.total_amount
            -
            (
                COALESCE(
                    (SELECT SUM(amount)
                     FROM pv_vbpvs
                     WHERE pv_vbpvs.purchase_voucher_id = purchase_vouchers.id),
                    0
                )
                +
                COALESCE(
                    (SELECT SUM(total_amount)
                     FROM vendor_debit_notes
                     WHERE vendor_debit_notes.purchase_voucher_id = purchase_vouchers.id
                       AND vendor_debit_notes.status = 'POSTED'),
                    0
                )
                +
                COALESCE(
                    (SELECT SUM(amount)
                     FROM adjustmentables
                     WHERE adjustmentables.purchase_voucher_id = purchase_vouchers.id
                       AND adjustmentables.adjustmentable_type = '{$vendorBankPaymentType}'
                    ),
                    0
                )
            )
        ) AS remaining_amount
    ");
    }
}
