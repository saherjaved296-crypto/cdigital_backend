<?php

namespace App\Repositories;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Transaction;
use App\Models\AccountCategory;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\SaleInvoiceRepositoryInterface;

class SaleInvoiceRepository implements SaleInvoiceRepositoryInterface
{
    protected $model;

    public function __construct(Sale $model)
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
        return $this->model->with('saleItems')->findOrFail($id);
    }

    public function create(array $data)
    {
        $current_year = date('y');
        $code = generateVoucherCode('sales', 'code', 10, 'SI-', $current_year);
        $otherSales = AccountCategory::where('name', 'LIKE', "%other sales%")->first();
        // $vendor = CustomerAndVendor::where('id', $data['vendor_id'])->first();

        try {
            DB::beginTransaction();

            // Create Sale Invoice
            $saleInvoice = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'customer_id' => $data['customer_id'],
                'project_id' => $data['project_id'],
                'other_sale_account_id' => $otherSales->chart_of_account_id,
                'code' => $code,
                'date' => formatDateYmd($data['date']),
                'invoice_number' => $data['invoice_number'],
                'description'          => $data['description'],
                'total_amount' => $data['total_amount'],
                'created_by_id'    => Auth::id(),
                'created_at'       => now(),
            ]);

            // Prepare Sale Invoice Items for Bulk Insert
            $items = [];
            if (!empty($data['sale_items'])){
                foreach ($data['sale_items'] as $item) {
                    $items[] = [
                        'sale_id' => $saleInvoice->id,
                        'description'                => $item['description'],
                        'amount'                => $item['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
    
                SaleItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'saleInvoice' => $saleInvoice
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $otherSales = AccountCategory::where('name', 'LIKE', "%other sales%")->first();

        try {
            DB::beginTransaction();

            // Update Sale Invoice
            $saleInvoice = $model->update([
                'customer_id' => $data['customer_id'],
                'project_id' => $data['project_id'],
                'other_sale_account_id' => $otherSales->chart_of_account_id,
                'date' => formatDateYmd($data['date']),
                'invoice_number' => $data['invoice_number'],
                'description'          => $data['description'],
                'total_amount' => $data['total_amount'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Sale Invoice Items for Bulk Insert
            $items = [];

            if (!empty($data['sale_items'])) {

                SaleItem::where('sale_id', $id)->delete();

                foreach ($data['sale_items'] as $item) {
                    $items[] = [
                        'sale_id' => $id,
                        'description'           => $item['description'],
                        'amount'                => $item['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                SaleItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'saleInvoice' => $saleInvoice
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function postSaleInvoice($id)
    {
        try {

            $saleInvoice = $this->model->where('id', $id)
                ->with(['saleItems'])
                ->first();

                // $saleInvoice->customer->chartOfAccount->id

            DB::beginTransaction();

            $total_debit = (float) collect($saleInvoice->saleItems)->sum('amount');
            $total_credit = (float) $saleInvoice->total_amount;

            if ($total_debit !== $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }


            $saleInvoice->update([
                'status' => 'POSTED'
            ]);

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $saleInvoice->id,
                'transactionable_type' => Sale::class,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            // vendor transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $saleInvoice->other_sale_account_id,
                'amount' => $saleInvoice->total_amount,
                'type' => 'CREDIT',
                'description' => $saleInvoice->description,
                'referance' => $saleInvoice->code,
            ]);


            // Customer Transaction
            foreach ($saleInvoice->saleItems as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $saleInvoice->customer->chartOfAccount->id,
                    'amount' => $item->amount,
                    'type' => 'DEBIT',
                    'description' => $saleInvoice->description,
                    'referance' => $saleInvoice->code,
                ]);
            }


            DB::commit();
            return [
                'success' => true,
                'saleInvoice' => $saleInvoice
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
}
