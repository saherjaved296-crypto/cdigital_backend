<?php

namespace App\Repositories;

use App\Models\Sale;
use App\Models\Transaction;
use App\Models\AccountCategory;
use App\Models\TransactionDetail;
use App\Models\CustomerCreditNote;
use Illuminate\Support\Facades\DB;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Models\CustomerCreditNoteTax;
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
        $status =  request()->get('status', '');
        // return ($search);
        return $this->model
        ->CompanyFilter()
         ->when($status, function ($query) use ($status) {
            $query->where('status', $status);
         })
        ->when($search, function ($query) use ($search) {
            $query->where('code', 'LIKE', "%{$search}%");
        })->with('sale', 'attachment', 'reason')->latest()->paginate($itemsPerPage);
    }
    public function find($id)
    {
            $searchCode = request('code');
            $customercreditnot = $this->model->with(['customer.chartOfAccount', 'saleChartOfAccount','creditNoteTaxes.tax.companyTaxAccount','creditNoteTaxes.saleTax','sale', 'attachment'])
            ->when(is_numeric($id), function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($searchCode, function ($query) use ($searchCode) {
                $query->orWhere('code', $searchCode);
            })
            ->first();

            if(!$customercreditnot){
                return [
                'success' => false,
                'message' => 'Customer credit note not found.'
                ];
            }
            return [
                    'success' => true,
                    'data' => $customercreditnot
            ];
            
    }

    public function create(array $data)
    {
        $code_response = generateCode('customer_credit_notes', 'CCN');

        $saleInvoice = Sale::where('id', $data['sale_invoice_id'])->first();  
        if (!$saleInvoice) {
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
                'sale_account_id' => $saleInvoice->sale_account_id,
                'sale_id' => $saleInvoice->id,
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'date' => formatDateYmd($data['date']),
                'description'          => $data['description'],
                'total_amount' => $data['total_amount'],
                'amount' => $data['amount'],
                'created_by_id'    => Auth::id(),
                'created_at'       => now(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'sales/customer-crdit-notes');

              $customerCreditNote->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            // Prepare Sale Invoice Items for Bulk Insert
            $taxes = [];
            if (!empty($data['taxes'])){
                foreach ($data['taxes'] as $item) {
                        $taxes[] = [
                            'customer_credit_note_id' => $customerCreditNote->id,
                            'tax_id' => $item['tax_id'],
                            'sale_tax_id' => $item['sale_tax_id'],
                            'amount'                => $item['amount'],
                            'created_by_id'           => Auth::id(),
                            'updated_by_id'           => Auth::id(),
                            'created_at'       => now(),
                            'updated_at'       => now(),
                        ];
                    
                }
                CustomerCreditNoteTax::insert($taxes);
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
            ->with(['creditNoteTaxes'])
            ->first();

           

            if ($customer_credit_note->id == $id && $customer_credit_note->status == 'POSTED') {
                return [
                    'success' => false,
                    'message' => "Bank Transfer Voucher already posted"
                ];
            }

            $total_debit = (float) collect($customer_credit_note->creditNoteTaxes)->sum('amount') + (float) $customer_credit_note->amount;
            $total_credit = (float) $customer_credit_note->total_amount;
            
            if ($total_debit !== $total_credit) {
                return [
                    'success' => false,
                    
                    'message' => "Debit amount and Credit amount must be equal.".$total_debit.$total_credit
                ];
            }
             DB::beginTransaction();
            

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $customer_credit_note->id,
                'transactionable_type' => CustomerCreditNote::class,
                'date' => $customer_credit_note->date,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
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

            // Other Sale Transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $customer_credit_note->sale_account_id,
                'amount' => $customer_credit_note->amount,
                'type' => 'DEBIT',
                'description' => $customer_credit_note->description,
                'reference' => $customer_credit_note->code,
            ]);

            // Insert Credit Note Taxes
            if (!empty($customer_credit_note->creditNoteTaxes)) {
                foreach ($customer_credit_note->creditNoteTaxes as $tax) {
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'chart_of_account_id' => $tax->tax->company_tax_account_id,
                        'amount' => $tax->amount,
                        'type' => 'DEBIT',
                        'description' => $customer_credit_note->description,
                        'reference' => $customer_credit_note->code,
                    ]);
                }
            }

            $customer_credit_note->update([
                'status' => 'POSTED',
                'approved_by_id'=> Auth::id(),
                'approved_date' => now(),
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
        $customerCreditNote = $this->model->findOrFail($id);
        if( !$customerCreditNote) {
            return [
                'success' => false,
                'message' => 'Sale Invoice not found.'
            ];
        }
        if ($customerCreditNote->status == 'POSTED') {
            return [
                'success' => false,
                'message' => "Credit Note already POSTED, cannot be updated."
            ];
        }

        try {
            DB::beginTransaction();

            // Create Sale Invoice
            $customerCreditNote->update([
                'customer_id' => $data['customer_id'],
                'sale_id' => $data['sale_invoice_id'],
                'date' => formatDateYmd($data['date']),
                'description'          => $data['description'],
                'total_amount' => $data['total_amount'],
                'amount' => $data['amount'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'sales/customer-crdit-notes');

              // Check if attachment exists
                if ($customerCreditNote->attachment) {
                    // update existing attachment
                    $customerCreditNote->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    // create new attachment
                    $customerCreditNote->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }

            // Prepare Sale Invoice Items for Bulk Insert
            $taxes = [];
            if (!empty($data['taxes'])){
                CustomerCreditNoteTax::where('customer_credit_note_id', $id)->delete();
                foreach ($data['taxes'] as $item) {
                        $taxes[] = [
                            'customer_credit_note_id' => $customerCreditNote->id,
                            'tax_id' => $item['tax_id'],
                            'sale_tax_id' => $item['sale_tax_id'],
                            'amount'                => $item['amount'],
                            'created_by_id'           => Auth::id(),
                            'updated_by_id'           => Auth::id(),
                            'created_at'       => now(),
                            'updated_at'       => now(),
                        ];
                    
                }
                CustomerCreditNoteTax::insert($taxes);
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

    public function getCreditNotes($customer_id = null)
    {
            $creditNotes = $this->model
            ->CompanyFilter()
            ->when($customer_id, function ($query, $customer_id) {
                $query->where('customer_id', $customer_id);
            })
            // ->whereColumn('amount', '!=', 'paid_amount')
            ->when(request('with_credit_note_id'), function ($query) {
                $query->orWhere('id', request('with_credit_note_id'));
            })
            ->with(['creditNoteTaxes'])
            ->when(request()->boolean('is_posted'), function ($query) {
                $query->where('status','POSTED');
            })
            ->get();

            if(!$creditNotes){
            return [
                'success' => false,
                'message' => 'Customer Credit Note not found.'
                ];
            }
            return [
                'success' => true,
                'creditNotes' => $creditNotes,
            ];
    }
}
