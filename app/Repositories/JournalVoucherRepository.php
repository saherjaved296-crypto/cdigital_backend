<?php

namespace App\Repositories;

use App\Models\Transaction;
use App\Models\JournalVoucher;
use App\Models\TransactionDetail;
use App\Models\JournalVoucherItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\JournalVoucherRepositoryInterface;

class JournalVoucherRepository implements JournalVoucherRepositoryInterface
{
    protected $model;

    public function __construct(JournalVoucher $model)
    {
        $this->model = $model;
    }

    public function all($type, $itemsPerPage, $search)
    {
        return $this->model->where('type', $type)
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'LIKE', "%{$search}%");
            })->paginate($itemsPerPage);
    }

    public function find($type, $id)
    {
        return $this->model->where('type', $type)->with(
            [
                'journalVoucherItems.chartOfAccount','creator','approver'
            ]
        )->findOrFail($id);
    }

    public function create($type, array $data)
    {
        $current_year = date('y');
        $prefix = $type == 'JOURNAL_VOUCHER' ? 'JV-' : 'CJV-';
        // Generate Voucher Code
        $code = generateVoucherCode('journal_vouchers', 'code', 11, $prefix, $current_year);


        // Check if the bank transfer voucher already exists
        $total_debit = number_format(collect($data['account_info'])->sum('amount'), 2, '.', '');
        $total_credit = number_format(collect($data['bank_to'])->sum('amount'), 2, '.', '');


        if ($total_debit !== $total_credit) {
            return [
                'success' => false,
                'message' => "Debit amount and Credit amount must be equal."
            ];
        }

        try {
            DB::beginTransaction();

            // Create Purchase Voucher
            $JournalVoucher = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'code' => $code,
                'date' => formatDateYmd($data['date']),
                'refrence_number' => $data['refrence_number'],
                'total_amount' => $data['total_amount'],
                'description'          => $data['description'],
                'type' => $type,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
            

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            if (!empty($data['account_info']) && !empty($data['bank_to'])) {
                foreach ($data['account_info'] as $item) {
                    $items[] = [
                        'journal_voucher_id' => $JournalVoucher->id,
                        'account_id' => $item['account_id'],
                        'amount'                => $item['amount'],
                        'type' => 'TRANSFER_FROM',
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
                foreach ($data['bank_to'] as $item) {
                    $items[] = [
                        'journal_voucher_id' => $JournalVoucher->id,
                        'account_id' => $item['account_id'],
                        'amount' => $item['amount'],
                        'type' => 'TRANSFER_TO',
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                JournalVoucherItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'bankTransferVoucher' => $JournalVoucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($type, $id, array $data)
    {
        
        $total_debit = number_format(collect($data['account_info'])->sum('amount'), 2, '.', '');
        $total_credit = number_format(collect($data['bank_to'])->sum('amount'), 2, '.', '');


        if ($total_debit !== $total_credit) {
            return [
                'success' => false,
                'message' => "Debit amount and Credit amount must be equal."
            ];
        }

        try {
            $model = $this->model->where('id', $id)
            ->where('type', $type)
            ->firstOrFail();
            DB::beginTransaction();

            // Update Purchase Voucher
            $journalVoucher = $model->update([
                'company_id' => Auth::user()->company_id,
                'date' => formatDateYmd($data['date']),
                'refrence_number' => $data['refrence_number'],
                'total_amount' => $data['total_amount'],
                'description'          => $data['description'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            if (!empty($data['account_info']) && !empty($data['bank_to'])) {
                JournalVoucherItem::where('journal_voucher_id', $id)->delete();
                foreach ($data['account_info'] as $item) {
                    $items[] = [
                        'journal_voucher_id' => $id,
                        'account_id' => $item['account_id'],
                        'amount'                => $item['amount'],
                        'type' => 'TRANSFER_FROM',
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
                foreach ($data['bank_to'] as $item) {
                    $items[] = [
                        'journal_voucher_id' => $id,
                        'account_id' => $item['account_id'],
                        'amount' => $item['amount'],
                        'type' => 'TRANSFER_TO',
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                JournalVoucherItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'journalVoucher' => $journalVoucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete($type, $id)
    {
        Log::info($type.$id);
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }

    public function postjournalVoucher($type, $id, array $data)
    {
        try {

            $journal_voucher = $this->model->where('id', $id)
                ->with(['journalVoucherItems'])
                ->first();

            DB::beginTransaction();

            if ($journal_voucher->id == $id && $journal_voucher->status == 'POSTED') {
                return [
                    'success' => false,
                    'message' => "Journal Vouhcer already posted"
                ];
            }

            $total_debit = (float) collect($journal_voucher->journalVoucherItems)->sum('amount');
            $total_credit = (float) $journal_voucher->total_amount;

            if ($total_debit !== $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal." . $total_debit . $total_credit
                ];
            }

            $journal_voucher->update([
                'status' => 'APPROVED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $journal_voucher->id,
                'transactionable_type' => JournalVoucher::class,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            
            // category transaction
            foreach ($journal_voucher->journalVoucherItems as $item) {
                // transfer freom =>credit

                if($item->type == 'TRANSFER_FROM'){
                    $item_has_amount = ItemhasAmount($item,'DEBIT');
                    
                    if($item_has_amount['success'] == false){
                        return [
                            'success'=>$item_has_amount['success'],
                           'message'=> $item_has_amount['message'],
                        ];
                    }
                }
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'chart_of_account_id' => $item->account_id,
                        'amount' => $item->amount,
                        'type'=> $item->type === 'TRANSFER_FROM' ? 'CREDIT' : 'DEBIT',
                        'description' => $journal_voucher->description,
                        'reference' => $journal_voucher->code,
                    ]);
            }


            DB::commit();
            return [
                'success' => true,
                'bankTransfer' => $journal_voucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
