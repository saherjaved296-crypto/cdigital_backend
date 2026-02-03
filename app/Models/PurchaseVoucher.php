<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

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

        // Total Paid = Adjusted From VBPV (On Account) + Debit Note + VBPV (Normal)
        // Total Remaining = Total Voucher Amount - (Adjusted From VBPV (On Account) + Debit Note + VBPV (Normal))

        $pvVbpv = DB::table('pv_vbpvs')
            ->selectRaw('purchase_voucher_id, SUM(amount) as total')
            ->whereNull('deleted_at')
            ->groupBy('purchase_voucher_id');

        $debitNotes = DB::table('vendor_debit_notes')
            ->selectRaw('purchase_voucher_id, SUM(total_amount) as total')
            ->where('status', 'POSTED')
            ->groupBy('purchase_voucher_id');

        $adjustments = DB::table('adjustmentables')
            ->selectRaw('purchase_voucher_id, SUM(amount) as total')
            ->where('adjustmentable_type', $vendorBankPaymentType)
            ->whereNull('deleted_at')
            ->groupBy('purchase_voucher_id');

        return $query
            ->leftJoinSub($pvVbpv, 'pv', 'pv.purchase_voucher_id', '=', 'purchase_vouchers.id')
            ->leftJoinSub($debitNotes, 'dn', 'dn.purchase_voucher_id', '=', 'purchase_vouchers.id')
            ->leftJoinSub($adjustments, 'adj', 'adj.purchase_voucher_id', '=', 'purchase_vouchers.id')
            ->selectRaw('
            purchase_vouchers.*,
            COALESCE(pv.total, 0)
          + COALESCE(dn.total, 0)
          + COALESCE(adj.total, 0)
            AS total_paid,
            purchase_vouchers.total_amount
            -
            (
                COALESCE(pv.total, 0)
              + COALESCE(dn.total, 0)
              + COALESCE(adj.total, 0)
            )
            AS remaining_amount
        ');
    }

    public function syncPaidAmount(): void
    {
        $vendorBankPaymentType = addslashes(\App\Models\VendorBankPayment::class);

        $pvTotal = DB::table('pv_vbpvs')
            ->where('purchase_voucher_id', $this->id)
            ->whereNull('deleted_at')
            ->sum('amount');

        $debitNoteTotal = DB::table('vendor_debit_notes')
            ->where('purchase_voucher_id', $this->id)
            ->where('status', 'POSTED')
            ->sum('total_amount');

        $adjustmentTotal = DB::table('adjustmentables')
            ->where('purchase_voucher_id', $this->id)
            ->where('adjustmentable_type', $vendorBankPaymentType)
            ->whereNull('deleted_at')
            ->sum('amount');

        $totalPaid = $pvTotal + $debitNoteTotal + $adjustmentTotal;

        $this->update([
            'paid_amount' => $totalPaid,
        ]);
    }
}
