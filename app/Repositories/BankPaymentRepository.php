<?php

namespace App\Repositories;

use App\Models\BankPayment;
use App\Models\BankPaymetItem;
use App\Repositories\Interfaces\BankPaymentRepositoryInterface;

class BankPaymentRepository implements BankPaymentRepositoryInterface
{
    protected $model;

    public function __construct(BankPayment $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->all();
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        $current_year = date('y');

        // check that company has record or not
        $exists = $this->model->where('company_id', Auth::user()->company_id)->exists();
        if ($exists) {
            // Get company's last record 
            $company_last_record = $this->model->where('company_id', Auth::user()->company_id)->latest()->first();

            $code = $company_last_record->code;


        }

        
        
        // Pad the counter to be 4 digits with leading zeros
        $formattedCounter = str_pad($counter, 4, '0', STR_PAD_LEFT);

        $code = "BPV-{$current_year}-{$formattedCounter}";

        try {
            DB::beginTransaction();
            // Create Purchase Voucher
            $bankPayment = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'bank_account_id' => $data['chart_of_account_id'],
                'code' => $code,
                'date' =>  $data['date'],
                'cheque_number' => $data['check_no'], 
                'total_amount' => $data['amount'], 
                'outstanding_amount' => $data['amount'], 
                'balance' => $data['balance'],
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            if (!empty($data['bank_payment_items'])) {
                foreach ($data['bank_payment_items'] as $item) {
                    $items[] = [
                        'bank_payment_id' =>  $bankPayment->id,
                        'account_id' => $item['account_id'],
                        'amount'                => $item['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                BankPaymetItem::insert($items);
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
}
