<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;

class BankCheque extends Model
{
    use softDeletes,CompanyFilterTrait;
    protected $guarded=[];

    protected $appends=[
        'payee_name',
        'customer_name'
    ];

    public function bankAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'bank_account_id');
    }

    public function chequable()
    {
        return $this->morphTo();
    }

    public function getCustomerNameAttribute(){
        if ($this->type !== 'DEBIT' || !$this->chequable) {
            return '';
        }
        return match ($this->chequable_type) {
            CustomerBankReceipt::class => $this->chequable?->customer?->name,
            OtherBankReceipt::class => 'Other Bank Receipt Voucher ('.$this->chequable?->code.').',
            BankTransferVoucherItem::class => 'Interbank Transfer Voucher ('.$this->chequable?->bankTransferVoucher->code.').',
            default => $this->chequable_type,
        };
    }

    public function getPayeeNameAttribute(){
        if ($this->type !== 'CREDIT' || !$this->chequable) {
            return '';
        }

        return match ($this->chequable_type) {

            VendorBankPayment::class =>
                $this->chequable?->chartOfAccount?->name
                ?? 'Linked Vendor Bank Payment voucher not found',

            OtherBankPayment::class =>
                $this->chequable?->purchaseRequisition?->vendor?->name
                ?? 'Other Bank Payment voucher (' . $this->chequable?->code . ')',

            CustomerRefundVoucher::class =>
                $this->chequable?->customer?->name
                ?? 'Linked Customer Refund voucher not found',

            AssetDesposal::class =>
                $this->chequable?->bankAccount?->name
                ?? 'Linked Asset Disposal not found',

            BankTransferVoucherItem::class =>
                'Interbank Transfer Voucher (' .
                $this->chequable?->bankTransferVoucher?->code . ')',

            CustomerBankReceipt::class =>
                $this->chequable?->customer?->name
                ?? 'Linked Customer Bank Receipt not found',

            OtherBankReceipt::class =>
                $this->chequable?->customer?->name
                ?? 'Linked Other Bank Receipt not found',

            default =>
            $this->chequable_type,
        };
    }

    #[Scope]
    public function withBalance(Builder $query, int $bankAccountId)
    {
        return $query
            ->where('bank_account_id', $bankAccountId)
            ->selectRaw('
                SUM(CASE WHEN type = "DEBIT" THEN cheque_amount ELSE 0 END)
              - SUM(CASE WHEN type = "CREDIT" THEN cheque_amount ELSE 0 END)
              AS balance
            ');
    }
}
