<?php

namespace App\Repositories;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\PurchaseOrder;
use App\Helpers\ResponseHelper;
use App\Models\ChartOfAccount;
use App\Models\PurchaseVoucher;
use App\Models\CustomerAndVendor;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use App\Models\PurchaseVoucherItem;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\PurchaseVoucherRepositoryInterface;

class PurchaseVoucherRepository implements PurchaseVoucherRepositoryInterface
{
    protected $model;

    public function __construct(PurchaseVoucher $model)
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
        return $this->model->with(
            [
                'vendor.chartOfAccount',
                'purchaseVoucherItems.account.categories',
                'createdBy',
                'approvedBy',
                'company'
            ])->findOrFail($id);
    }

    public function create(array $data)
    {

        // return [
        //     'success' => true,
        //     'purchaseVoucher' => $data
        // ];

        // $existingPurchaseVoucher = $this->model->where('purchase_order_id', $data['purchase_order_id'])->first();
        
        // if($existingPurchaseVoucher){
        //     return [
        //         'success' => false,
        //         'message' => "Purchase Voucher for this Purchase Order already exists"
        //     ];
        // }

        $current_year = date('y');

            // Generate Voucher Code
            $code = generateVoucherCode('purchase_vouchers', 'code', 11, 'PV-', $current_year);

            // $purchase_order = PurchaseOrder::where('id', $data['purchase_order_id'])
            // ->with('purchaseQuotation.vendor')->first();
            

            $vendor = CustomerAndVendor::where('id', $data['vendor_id'])->first();

            $vendorAccount = ChartOfAccount::find($vendor->chart_of_account_id);

            $tax_amount = ($data['total_amount'] * $vendorAccount->rate) / 100;
        
        try {
            DB::beginTransaction();
            
            


            // Create Purchase Voucher
            $purchaseVoucher = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'purchase_requisition_id' => $data['purchase_requisition_id'],
                'vendor_id' => $data['vendor_id'],
                'code' => $code,
                'date' => formatDateYmd($data['date']),
                'bill_invoice_date' => formatDateYmd($data['bill_invoice_date']),
                'bill_invoice_number' => $data['bill_invoice_number'],
                'total_amount' => $data['total_amount'],
                'tax_amount' => $tax_amount,
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            if (!empty($data['account_info'])) {
                foreach ($data['account_info'] as $item) {
                    $items[] = [
                        'purchase_voucher_id' => $purchaseVoucher->id,
                        'account_id' => $item['account_id'],
                        'amount'                => $item['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                PurchaseVoucherItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'purchaseVoucher' => $purchaseVoucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function postPurchaseVoucher($id)
    {
        try {

            $purchase_voucher = $this->model->where('id', $id)
            ->with(['vendor','purchaseVoucherItems'])
            ->first();

            DB::beginTransaction();

            if ($purchase_voucher->id == $id && $purchase_voucher->status == 'POSTED') {
                return [
                    'success' => false,
                    'message' => "Purchase Voucher already posted"
                ];
            }

            $total_debit = collect($purchase_voucher->purchaseVoucherItems)->sum('amount');
            $total_credit = $purchase_voucher->total_amount;

            if ($total_debit !== $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }
            
            $purchase_voucher->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $purchase_voucher->id,
                'transactionable_type' => PurchaseVoucher::class,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            // vendor transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $purchase_voucher->vendor->chart_of_account_id,
                'amount' => $purchase_voucher->total_amount,
                'type' => 'CREDIT',
                'description' => $purchase_voucher->description,
                'reference' => $purchase_voucher->code,
            ]);


            // category transaction
            foreach ($purchase_voucher->purchaseVoucherItems as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $item->account_id,
                    'amount' => $item->amount,
                    'type' => 'DEBIT',
                    'description' => $purchase_voucher->description,
                    'reference' => $purchase_voucher->code,
                ]);
            }

            
            DB::commit();
            return [
                'success' => true,
                'purchaseVoucher' => $purchase_voucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $vendor = $model->vendor;

            $vendorAccount = ChartOfAccount::find($vendor->chart_of_account_id);

            $tax_amount = ($data['amount'] * $vendorAccount->rate) / 100;
        try {
            DB::beginTransaction();

            // Update Purchase Voucher
            $purchaseVoucher = $model->update([
                'date' => formatDateYmd($data['date']),
                'bill_invoice_date' => formatDateYmd($data['bill_invoice_date']),
                'bill_invoice_number' => $data['bill_invoice_number'],
                'total_amount' => $data['amount'],
                'tax_amount' => $tax_amount,
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            if (!empty($data['account_info'])) {

                PurchaseVoucherItem::where('purchase_voucher_id', $id)->delete();

                foreach ($data['account_info'] as $item) {
                    $items[] = [
                        'purchase_voucher_id' => $id,
                        'account_id' => $item['account_id'],
                        'amount'                => $item['amount'],
                        'updated_by_id'           => Auth::id(),
                        'updated_at'       => now(),
                    ];
                }

                PurchaseVoucherItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'purchaseVoucher' => $purchaseVoucher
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

    public function voucherSubCategories(){
        return  Category::whereNotNull('parent_id')->whereHas('chartOfAccount')->with('chartOfAccount')->get();
     }
}
