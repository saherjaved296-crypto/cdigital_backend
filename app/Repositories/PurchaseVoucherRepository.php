<?php

namespace App\Repositories;

use App\Models\Category;
use App\Models\CustomerAndVendor;
use App\Models\PurchaseOrder;
use App\Models\PurchaseVoucher;
use App\Models\PurchaseVoucherItem;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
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
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {

        
        try {
            DB::beginTransaction();
            
            $current_year = date('y');

            // Generate Voucher Code
            $code = generateVoucherCode('purchase_vouchers', 'code', 10, 'PV-', $current_year);

            $purchase_order = PurchaseOrder::where('id', $data['purchase_order_id'])
            ->with('purchaseQuotation.vendor')->first();

            $vendor_id = $purchase_order->purchaseQuotation->vendor->id;

            // Create Purchase Voucher
            $purchaseVoucher = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'vendor_id' => $vendor_id,
                'purchase_order_id' => $data['purchase_order_id'],
                'code' => $code,
                'date' => formatDateYmd($data['date']),
                'bill_invoice_date' => formatDateYmd($data['bill_invoice_date']),
                'bill_invoice_number' => $data['bill_invoice_number'],
                'total_amount' => $data['amount'],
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
            return $purchaseVoucher;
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

            
            $purchase_voucher->update([
                'status' => 'POSTED'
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
            ]);

            $items = [];

            // category transaction
            foreach ($purchase_voucher->purchaseVoucherItems as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $item->account_id,
                    'amount' => $item->amount,
                    'type' => 'DEBIT',
                ]);
            }
            
            DB::commit();
            return $purchase_voucher;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $model->update($data);
        return $model;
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
