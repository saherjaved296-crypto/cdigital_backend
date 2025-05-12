<?php

namespace App\Repositories;

use App\Models\Tax;
use App\Models\Transaction;
use App\Models\ChartOfAccount;
use App\Models\AccountCategory;
use App\Models\PurchaseVoucher;
use App\Models\CustomerAndVendor;
use App\Models\TransactionDetail;
use App\Models\VendorBankPayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\VendorBankPaymentItem;
use App\Repositories\Interfaces\VendorBankPaymentRepositoryInterface;

class VendorBankPaymentRepository implements VendorBankPaymentRepositoryInterface
{
    protected $model;

    public function __construct(VendorBankPayment $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        return $this->model
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'LIKE', "%{$search}%");
            })->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->with([
            'vendorBankPaymentItems.purchaseVoucher',
            'chartOfAccount.customerAndVendors',
            'bankChartOfAccount',
            'lessTaxChartOfAccount',
            'creator',
            'approved_by'
            ])->findOrFail($id);
    }

    public function create(array $data)
    {
        $current_year = date('y');
        $code = generateVoucherCode('vendor_bank_payments', 'code', 12, 'BPV-', $current_year);
        $vendor = CustomerAndVendor::where('id', $data['vendor_id'])->first();
        $lessTax = AccountCategory::where('name', 'LIKE', "%less tax%")->first();

        if (!$lessTax) {
            return [
                'success' => false,
                'message' => "Less Tax account does not exists"
            ];
        }

        try {
            DB::beginTransaction();

            // Create Vendor Bank Payment
            $vendorBankPayment = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'vendor_account_id' => $vendor->chart_of_account_id,
                'bank_account_id' => $data['bank_account_id'],
                'less_tax_account_id' => $lessTax->chart_of_account_id,
                'code' => $code,
                'date' => formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'description'          => $data['description'],
                'total_amount' => $data['total_amount'],
                'less_tax_amount' => $data['less_tax_amount'],
                'cheque_amount' => $data['cheque_amount'],
                'on_account' => $data['on_account'],
                'created_by_id'    => Auth::id(),
                'created_at'       => now(),
            ]);

            // Prepare Vendor Bank Payment Items for Bulk Insert
            $items = [];
            if (!empty($data['vendor_bank_payment_items'])){
                foreach ($data['vendor_bank_payment_items'] as $item) {
                    $items[] = [
                        'vendor_bank_payment_id' => $vendorBankPayment->id,
                        'purchase_voucher_id' => $item['purchase_voucher_id'],
                        'amount'                => $item['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
    
                VendorBankPaymentItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'vendorBankPayment' => $vendorBankPayment
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $vendor = CustomerAndVendor::where('id', $data['vendor_id'])->first();

        try {
            DB::beginTransaction();

            // Update Vendor Bank Payment
            $vendorBankPayment = $model->update([
                'vendor_account_id' => $vendor->chart_of_account_id,
                'bank_account_id' => $data['bank_account_id'],
                'date' => formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'description'          => $data['description'],
                'total_amount' => $data['total_amount'],
                'less_tax_amount' => $data['less_tax_amount'],
                'cheque_amount' => $data['cheque_amount'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Vendor Bank Payment Items for Bulk Insert
            $items = [];

            if (!empty($data['vendor_bank_payment_items'])) {

                VendorBankPaymentItem::where('vendor_bank_payment_id', $id)->delete();

                foreach ($data['vendor_bank_payment_items'] as $item) {
                    $items[] = [
                        'vendor_bank_payment_id' => $id,
                        'purchase_voucher_id' => $item['purchase_voucher_id'],
                        'amount'                => $item['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                VendorBankPaymentItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'vendorBankPayment' => $vendorBankPayment
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function postVendorBankPayment($id)
    {
        try {

            $vendorBankPayment = $this->model->where('id', $id)
                ->with(['vendorBankPaymentItems'])
                ->first();

            DB::beginTransaction();

            $total_debit = (float) $vendorBankPayment->total_amount;
            $total_credit = (float) $vendorBankPayment->cheque_amount + $vendorBankPayment->less_tax_amount;

            if ($total_debit !== $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $vendorBankPayment->id,
                'transactionable_type' => VendorBankPayment::class,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            // vendor transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $vendorBankPayment->vendor_account_id,
                'amount' => $vendorBankPayment->total_amount,
                'type' => 'DEBIT',
                'description' => $vendorBankPayment->description,
                'reference' => $vendorBankPayment->code,
            ]);
            
            // bank transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $vendorBankPayment->bank_account_id,
                'amount' => $vendorBankPayment->cheque_amount,
                'type' => 'CREDIT',
                'description' => $vendorBankPayment->description,
                'reference' => $vendorBankPayment->code,
            ]);

            // less Tax transaction
            if($vendorBankPayment->less_tax_amount != 0 && $vendorBankPayment->cheque_amount == $vendorBankPayment->total_amount){
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $vendorBankPayment->less_tax_account_id,
                    'amount' => $vendorBankPayment->less_tax_amount,
                    'type' => 'CREDIT',
                    'description' => $vendorBankPayment->description,
                    'reference' => $vendorBankPayment->code,
                ]);
            }
            
            $vendorBankPayment->update([
                'status' => 'APPROVED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);

            // category transaction
            foreach ($vendorBankPayment->vendorBankPaymentItems as $vendorBankPaymentItem) {
                $purchaseVoucher = PurchaseVoucher::where('id',$vendorBankPaymentItem->purchase_voucher_id)->first();
                $purchaseVoucher->update([
                    'paid_amount' => $purchaseVoucher->paid_amount + $vendorBankPaymentItem->amount
                ]);
            }


            DB::commit();
            return [
                'success' => true,
                'vendorBankPayment' => $vendorBankPayment
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }

    public function getPurchaseVoucher($id)
    {
        return PurchaseVoucher::whereColumn('paid_amount', '<', 'total_amount')->whereHas('vendor.customerAndVendors',function($query) use($id){
            return $query->where('id',$id)->where('type','VENDOR');
        })->with('purchaseVoucherTaxes.tax')->get();
    }

    public function getVendorPurchaseVouchers($vendor_id)
    {
        $vendor = CustomerAndVendor::where('id', $vendor_id)->first();

        $data['purchaseVouchers'] = PurchaseVoucher::where('vendor_account_id', $vendor->chart_of_account_id)->where('status','POSTED')
        ->whereColumn('paid_amount', '<', 'total_amount')
        ->with('purchaseVoucherItems.account','purchaseVoucherTaxes')->get();

        $purchaseVoucher_ids = PurchaseVoucher::where('vendor_account_id', $vendor->chart_of_account_id)->where('status','POSTED')
        ->whereColumn('paid_amount', '<', 'total_amount')->pluck('id');

        $data['taxes'] = Tax::whereHas('purchaseVoucherTaxes', function($query)use($purchaseVoucher_ids){
            $query->whereIn('purchase_voucher_id',$purchaseVoucher_ids);
        })->get();

        return $data;
    }
}
