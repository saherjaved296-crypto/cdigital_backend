<?php

namespace App\Repositories;

use App\Models\Transaction;
use App\Models\AccountCategory;
use App\Models\TransactionDetail;
use App\Models\CustomerCreditNote;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\CustomerCreditNoteItem;
use App\Repositories\Interfaces\CustomerCreditNoteRepositoryInterface;

class CustomerCreditNoteRepository implements CustomerCreditNoteRepositoryInterface
{
    protected $model;

    public function __construct(CustomerCreditNote $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        // return ($search);
        return $this->model
        ->when($search, function ($query) use ($search) {
            $query->where('code', 'LIKE', "%{$search}%");
        })->with('sale')->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->with(['customer.chartOfAccount', 'otherSalesChartOfAccount','customerCreditNoteItems.saleItem','sale','customer.chartOfAccount'])->findOrFail($id);
    }

    public function create(array $data)
    {
        $current_year = date('y');
        $code = generateVoucherCode('customer_credit_notes', 'code', 12, 'CCN-', $current_year);
        $otherSales = AccountCategory::where('name', 'LIKE', "%other sales%")->first();

        if (!$otherSales) {
            return [
                'success' => false,
                'message' => "Other Sales account does not exists"
            ];
        }
        // Check if the customer credit note already exists
        $customer_credit_note = $this->model->where('sale_id', $data['invoice_number'])
        ->where('customer_id', $data['customer_id'])
        ->where('company_id', Auth::user()->company_id)
        ->where('status', '!=', 'POSTED')
        ->first();
        if ($customer_credit_note) {
            return [
                'success' => false,
                'message' => "Customer Credit Note already available for this Sale Invoice"
            ];
        }

        try {
            DB::beginTransaction();

            // Create Sale Invoice
            $customerCreditNote = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'customer_id' => $data['customer_id'],
                'sale_account_id' => $otherSales->chart_of_account_id,
                'sale_id' => $data['invoice_number'],
                'code' => $code,
                'date' => formatDateYmd($data['date']),
                'description'          => $data['description'],
                'total_amount' => $data['total_amount'],
                'status'=>'PENDING',
                'created_by_id'    => Auth::id(),
                'created_at'       => now(),
            ]);

            // Prepare Sale Invoice Items for Bulk Insert
            $items = [];
            if (!empty($data['sale_items'])){
                foreach ($data['sale_items'] as $item) {
                    if(!empty($item['description']) && !empty($item['amount'])){
                        $items[] = [
                            'customer_credit_note_id' => $customerCreditNote->id,
                            'sale_item_id' => $item['sale_item_id'],
                            'description'                => $item['description'],
                            'amount'                => $item['amount'],
                            'created_by_id'           => Auth::id(),
                            'updated_by_id'           => Auth::id(),
                        ];
                    }
                }
    
                CustomerCreditNoteItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'customerCreditNote' => $customerCreditNote
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function postCustomerCreditNote($id,array $data)
    {
        try {

            $customer_credit_note = $this->model->where('id', $id)
            ->with(['customerCreditNoteItems'])
            ->first();

            DB::beginTransaction();

            if ($customer_credit_note->id == $id && $customer_credit_note->status == 'POSTED') {
                return [
                    'success' => false,
                    'message' => "Bank Transfer Voucher already posted"
                ];
            }

            $total_debit = (float) collect($customer_credit_note->customerCreditNoteItems)->sum('amount');
            $total_credit = (float) $customer_credit_note->total_amount;
            
            if ($total_debit !== $total_credit) {
                return [
                    'success' => false,
                    
                    'message' => "Debit amount and Credit amount must be equal.".$total_debit.$total_credit
                ];
            }
            
            $customer_credit_note->update([
                'status' => 'APPROVED',
                'approved_by_id'=> Auth::id(),
                'approved_date' => now(),
            ]);

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $customer_credit_note->id,
                'transactionable_type' => CustomerCreditNote::class,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);
            // Other Sale Transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $customer_credit_note->sale_account_id,
                'amount' => $customer_credit_note->total_amount,
                'type' => 'DEBIT',
                'description' => $customer_credit_note->description,
                'reference' => $customer_credit_note->code,
            ]);


            // Customer Transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $customer_credit_note->customer->chartOfAccount->id,
                'amount' => $customer_credit_note->total_amount,
                'type' => 'CREDIT',
                'description' => $customer_credit_note->description,
                'reference' => $customer_credit_note->code,
            ]);

            
            DB::commit();
            return [
                'success' => true,
                'bankTransfer' => $customer_credit_note
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id,array $data)
    {
        $otherSales = AccountCategory::where('name', 'LIKE', "%other sales%")->first();

        if (!$otherSales) {
            return [
                'success' => false,
                'message' => "Other Sales account does not exists"
            ];
        }
        // Check if the customer credit note already exists
        $customer_credit_note = $this->model->where('sale_id', $data['invoice_number'])
        ->where('customer_id', $data['customer_id'])
        ->where('company_id', Auth::user()->company_id)
        ->where('status', '!=', 'POSTED')
        ->where('id', '!=', $id)
        ->first();
        if ($customer_credit_note) {
            return [
                'success' => false,
                'message' => "Customer Credit Note already available for this Sale Invoice"
            ];
        }

        try {
            $model = $this->model->findOrFail($id);
            DB::beginTransaction();

            // Create Sale Invoice
            $customerCreditNote = $model->update([
                'customer_id' => $data['customer_id'],
                'sale_account_id' => $otherSales->chart_of_account_id,
                'sale_id' => $data['invoice_number'],
                'date' => formatDateYmd($data['date']),
                'description'          => $data['description'],
                'total_amount' => $data['total_amount'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            // Prepare Sale Invoice Items for Bulk Insert
            $items = [];
            if (!empty($data['sale_items'])){
                CustomerCreditNoteItem::where('customer_credit_note_id', $id)->delete();
                foreach ($data['sale_items'] as $item) {
                    if(!empty($item['description']) && !empty($item['amount'])){
                        $items[] = [
                            'customer_credit_note_id' => $id,
                            'sale_item_id' => $item['sale_item_id'],
                            'description'                => $item['description'],
                            'amount'                => $item['amount'],
                            'created_by_id'           => Auth::id(),
                            'updated_by_id'           => Auth::id(),
                        ];
                    }
                }
    
                CustomerCreditNoteItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'customerCreditNote' => $customerCreditNote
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
