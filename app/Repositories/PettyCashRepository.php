<?php

namespace App\Repositories;

use App\Models\PettyCash;
use App\Models\Transaction;
use App\Models\PettyCashItem;
use App\Models\ChartOfAccount;
use App\Models\AccountCategory;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ChartOfAccountController;
use App\Repositories\Interfaces\PettyCashRepositoryInterface;

class PettyCashRepository implements PettyCashRepositoryInterface
{
    protected $model;

    public function __construct(PettyCash $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        // return ($search);
        $status =  request()->get('status', '');
        return $this->model
        ->CompanyFilter()
        ->when($search, function ($query) use ($search) {
            $query->where('code', 'LIKE', "%{$search}%");
        })
        ->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->withSum('pettyCashItems', 'amount')
        ->with('attachment', 'reason')->latest()->paginate($itemsPerPage);
    }
    public function find($id)
    {
        $searchCode = request('code');
        $pettycash = $this->model->with(
            [
                'chartOfAccount','pettyCashItems.chartOfAccount', 'attachment'
            ])
        ->when(is_numeric($id), function ($query) use ($id) {
            $query->where('id', $id);
        })
        ->when($searchCode, function ($query) use ($searchCode) {
            $query->orWhere('code', $searchCode);
        })
        ->first();

        if(!$pettycash){
            return [
            'success' => false,
            'message' => 'Petty Cash not found.'
            ];
        }
        return [
                'success' => true,
                'data' => $pettycash
        ];
        
    }

    public function create(array $data)
    {
        $code_response = generateCode('petty_cashes', 'PC');



        // Check if the Petty Cash already exists
        $total_debit = number_format(collect($data['sale_items'])->sum('amount'), 2, '.', '');
        $total_credit = (float) $data['cash_in_hand'];


        if ($total_debit > $total_credit) {
            return [
                'success' => false,
                'message' => "Debit amount and Credit amount must be equal."
            ];
        }

        if(!$data['petty_cash_account_id']){
            return [
                'success' => false,
                'message' => "Petty Cash Account is required."
            ];
        }

        try {
            DB::beginTransaction();

            // Create Purchase Voucher
            $pettycash = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'date' => formatDateYmd($data['date']),
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'petty_cash_account_id'=> $data['petty_cash_account_id'],
                'status' => 'PENDING',
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'pc/petty-cash-registers');

              $pettycash->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            if (!empty($data['sale_items'])) {
                foreach ($data['sale_items'] as $item) {
                    $date = formatDateYmd($item['expense_date']);
                    $items[] = [
                        'petty_cash_id' => $pettycash->id,
                        'expense_account_id' => $item['account_id'],
                        'expense_date' => $date,
                        'amount'                => $item['amount'],
                        'description' => $item['description'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
                PettyCashItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'pettyCash' => $pettycash
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id,array $data)
    {
        $model = $this->model->findOrFail($id); 

        $total_debit = (float) collect($data['sale_items'])->sum('amount');
        $total_credit = (float) $data['cash_in_hand'];


        if ($total_debit > $total_credit) {
            return [
                'success' => false,
                'message' => "Debit amount and Credit amount must be equal."
            ];
        }

        if(!$data['petty_cash_account_id']){
            return [
                'success' => false,
                'message' => "Petty Cash Account is required."
            ];
        }

        if( !$model) {
            return [
                'success' => false,
                'message' => 'Petty Cash not found.'
            ];
        }
        if ($model->status == 'POSTED') {
            return [
                'success' => false,
                'message' => "Petty Cash already POSTED, cannot be updated."
            ];
        }

        try {
            DB::beginTransaction();

            // Create Purchase Voucher
            $pettycash = $model->update([
                'company_id' => Auth::user()->company_id,
                'date' => formatDateYmd($data['date']),
                'petty_cash_account_id'=> $data['petty_cash_account_id'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'pc/petty-cash-registers');

              // Check if attachment exists
                if ($model->attachment) {
                    // update existing attachment
                    $model->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    // create new attachment
                    $model->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            if (!empty($data['sale_items'])) {
                PettyCashItem::where('petty_cash_id', $id)->delete();
                foreach ($data['sale_items'] as $item) {
                    $date = formatDateYmd($item['expense_date']);
                    $items[] = [
                        'petty_cash_id' => $id,
                        'expense_account_id' => $item['account_id'],
                        'expense_date' => $date,
                        'amount'                => $item['amount'],
                        'description' => $item['description'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }
                

                PettyCashItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'pettyCash' => $pettycash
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

    public function postPettyCash($id, array $data)
    {
        try {

            $petty_cash = $this->model->where('id', $id)
                ->with(['pettyCashItems'])
                ->first();

            DB::beginTransaction();

            if ($petty_cash->id == $id && $petty_cash->status == 'POSTED') {
                return [
                    'success' => false,
                    'message' => "Petty Cash already posted"
                ];
            }

            $account_id = AccountCategory::where('name', 'Like','%petty cash%')->first()->chart_of_account_id;
            
            $total_credit = (float) collect($petty_cash->pettyCashItems)->sum('amount');
            $total_debit = getAccountAmount($petty_cash->petty_cash_account_id);
            
            // return $total_debit
            if ($total_debit['balance'] < $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal." .$total_debit['balance'] .'      '. $total_credit
                ];
            }

            $petty_cash->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'approval_date' => now(),
            ]);

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $petty_cash->id,
                'transactionable_type' => PettyCash::class,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);




            // category transaction
            foreach ($petty_cash->pettyCashItems as $item) {
                // transfer freom =>credit

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $item->expense_account_id,
                    'amount' => $item->amount,
                    'type' => 'DEBIT',
                    'description' => $item->description,
                    'reference' => $petty_cash->code,
                ]);

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $petty_cash->petty_cash_account_id,
                    'amount' => $item->amount,
                    'type' => 'CREDIT',
                    'description' => $item->description,
                    'reference' => $petty_cash->code,
                ]);
            }


            DB::commit();
            return [
                'success' => true,
                'pettyCash' => $petty_cash
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getPettyCahes(){
        $pettyCashes = $this->model->CompanyFilter()->where('status','POSTED')->get();
        if(!$pettyCashes){
            return [
            'success' => false,
            'message' => 'Petty Cashes not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $pettyCashes,
        ];
    }
}
