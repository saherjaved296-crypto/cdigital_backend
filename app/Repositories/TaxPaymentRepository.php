<?php

namespace App\Repositories;

use App\Models\Tax;
use App\Models\PvVbpvTax;
use App\Models\TaxPayment;
use App\Models\Transaction;
use App\Models\TaxPaymentItem;
use App\Models\TransactionDetail;
use App\Models\VendorBankPayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\TaxPaymentRepositoryInterface;

class TaxPaymentRepository implements TaxPaymentRepositoryInterface
{
    protected $model;

    public function __construct(TaxPayment $model)
    {
        $this->model = $model;
    }

    public function all()
    {
         $row = (int) request('row', 10);

         if ($row < 1 || $row > 100) {
             abort(400, 'The per-page parameter must be an integer between 1 and 100.');
         }
         $taxPayment =  $this->model::with('tax_payment_items','company')->filter(request(['search']))->paginate($row)->appends(request()->query());
 
         return $taxPayment;
    }

    public function find($id)
    {
        return $this->model->with('tax_payment_items.vendor_bank_payment.chartOfAccount','bank_account','createdBy','approved_by')->findOrFail($id);
    }
    public function getVendorBankPayments(){
        return $query = VendorBankPayment::with('chartOfAccount.customerAndVendors')->get();
    }
    public function getVbpvTaxes(){
        $data['vpbvTaxes'] = VendorBankPayment::CompanyFilter()->where('status','POSTED')->whereHas('pvVbpv.pvVbpvTax',function($query){
            $query->whereIn('tax_id',request()->tax_ids)->whereColumn('amount','!=','paid_amount');
        })->with(['pvVbpv.pvVbpvTax'=>function($query){
            $query->whereIn('tax_id',request()->tax_ids)->whereColumn('amount','!=','paid_amount');
        }])->get();

        // $data['vpbvTaxes'] = VendorBankPayment::CompanyFilter()->where('status','POSTED')->whereHas('pvVbpv.pvVbpvTax',function($query){
        //     $query->whereIn('tax_id',request()->tax_ids)->whereColumn('amount','!=','paid_amount');
        // })->with(['pvVbpv.pvVbpvTax'=>function($query){
        //     $query->whereIn('tax_id',request()->tax_ids)->whereColumn('amount','!=','paid_amount');
        // }])->get();

        $data['taxes'] = Tax::whereIn('id',request()->tax_ids)->get();
        return $data;
    }

    public function create(array $data)
    {
        $current_year = date('y');
        // check that company has record or not
        $exists = $this->model->where('company_id', Auth::user()->company_id)->exists();
        if ($exists) {
            // Get company's last record 
            $company_last_record = $this->model->where('company_id', Auth::user()->company_id)->latest()->first();

            $get_code = $company_last_record->code;

            $code_number = explode('-',$get_code);

            $newCode = (int) $code_number[2]+1;

            $use_code = str_pad($newCode, 4, '0', STR_PAD_LEFT);

            $code = "TPV-{$current_year}-$use_code";
        }else{
             $code = "TPV-{$current_year}-0001";
        }
        try {
            DB::beginTransaction();
            // Create Purchase Voucher
            $taxPayment = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'bank_account_id' => $data['chart_of_account_id'],
                'code' => $code,
                'date' =>  $data['date'],
                'challan_number' => $data['challan_no'], 
                'cheque_number' => $data['check_no'], 
                'total_amount' => $data['amount'], 
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            if (!empty($data['tax_payment_items'])) {
                foreach ($data['tax_payment_items'] as $item) {
                    $items[] = [
                        'tax_payment_id' =>  $taxPayment->id,
                        'vendor_bank_payment_id' => $item['vendor_bank_payment_id'],
                        'amount'                => $item['less_tax_amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                TaxPaymentItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'TaxPayment' => $taxPayment
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        try {
            DB::beginTransaction();
            // Create Purchase Voucher
             $taxPayment = $model->update([
                'bank_account_id' => $data['chart_of_account_id'],
                'date' =>  $data['date'],
                'challan_number' => $data['challan_no'], 
                'cheque_number' => $data['check_no'], 
                'total_amount' => $data['amount'], 
                'description'          => $data['description'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];
            
            if (!empty($data['tax_payment_items'])) {
                TaxPaymentItem::where('tax_payment_id', $id)->delete();
                foreach ($data['tax_payment_items'] as $item) {
                    $items[] = [
                        'tax_payment_id' =>  $id,
                        'vendor_bank_payment_id' => $item['vendor_bank_payment_id'],
                        'amount'                => $item['less_tax_amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                TaxPaymentItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'TaxPayment' =>  $taxPayment
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateTaxPaymentStatus($id,$status){
        $model = $this->model->findOrFail($id);
        try {
            

            $taxPayment = $this->model->where('id', $id)
            ->with(['bank_account','tax_payment_items'])
            ->first();
           if ($taxPayment->id == $id && $taxPayment->status == 'APPROVED') {
                return [
                    'success' => false,
                    'message' => "Tax Payment already approved"
                ];
            }

            $total_debit = collect($taxPayment->tax_payment_items)->sum('amount');
            $total_credit = $taxPayment->total_amount;

           
            if ($total_debit !== $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }

           

            DB::beginTransaction();
            // dd($model->status);
            if ($model->status=='PENDING') {
                
                // Update Purchase Requisition Status
                $model->update([
                    'status'       => $status,
                    'approved_by_id' => Auth::id(),
                    'updated_by_id'    => Auth::id(),
                    'updated_at'       => now(),
                ]);
            }

            if ($status=='APPROVED') {
                $transaction = Transaction::create([
                    'company_id' => Auth::user()->company_id,
                    'transactionable_id' => $taxPayment->id,
                    'transactionable_type' => TaxPayment::class,
                    'created_by_id'    => Auth::id(),
                    'updated_by_id'    => Auth::id(),
                ]);
    
                 // vendor transaction
                 TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $taxPayment->bank_account->id,
                    'amount' => $taxPayment->total_amount,
                    'type' => 'CREDIT',
                    'description' => $taxPayment->description,
                    'reference' => $taxPayment->code,
                ]);
                // category transaction
                foreach ($taxPayment->tax_payment_items as $tax_payment_item) {
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'chart_of_account_id' => $tax_payment_item->vendor_bank_payment->lessTaxChartOfAccount->id,
                        'amount' => $tax_payment_item->amount,
                        'type' => 'DEBIT',
                        'description' => $taxPayment->description,
                        'reference' => $taxPayment->code,
                    ]);
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }
}
