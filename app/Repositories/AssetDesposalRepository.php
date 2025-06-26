<?php

namespace App\Repositories;

use App\Models\BankCheque;
use App\Models\Transaction;
use App\Models\AssetDesposal;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\AssetDesposalRepositoryInterface;

class AssetDesposalRepository implements AssetDesposalRepositoryInterface
{
    protected $model;

    public function __construct(AssetDesposal $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        // return $this->model->all();
        $status =  request()->get('status', '');
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }
        $AssetDesposals =  $this->model::CompanyFilter()
        ->with('asset','bankAccount','company', 'attachment', 'reason')
        ->latest()
        ->filter(request(['search']))
        ->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->latest()->paginate($row)->appends(request()->query());

        return $AssetDesposals;
    }

    public function find($id)
    {
        $searchCode = request('code');
        $AssetDesposal = $this->model->with('bankAccount','asset.assetAccount','asset.assetAccount','asset.assetExpenseAccount','asset.asseetAccumulatedDepreciationAccount','createdBy','chequable','approved_by', 'attachment')
        ->when(is_numeric($id), function ($query) use ($id) {
            $query->where('id', $id);
        })
        ->when($searchCode, function ($query) use ($searchCode) {
            $query->orWhere('code', $searchCode);
        })
        ->first();

        if(!$AssetDesposal){
            return [
            'success' => false,
            'message' => 'Asset not found.'
            ];
        }
        return [
                'success' => true,
                'data' => $AssetDesposal
        ];
        
    }

    public function create(array $data)
    {
        // return $data;
        $code_response = generateCode('asset_desposals','ADPV');

        // return $code_response;
        try {
            DB::beginTransaction();
            // Create Purchase Voucher
            $assetDesposal = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'asset_id' => $data['asset_id'],
                'bank_account_id' => $data['bank_account_id'],
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'date' =>  formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'], 
                'cheque_amount' => $data['cheque_amount'], 
                'cost_of_sale' => $data['cost_of_sale'], 
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            $assetDesposal->chequable()->create([
                'company_id' => Auth::user()->company_id,
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'presenting_date' => formatDateYmd($data['presenting_date']),
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'Assest/Assets-Desposals');

              $assetDesposal->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            DB::commit();
            return [
                'success' => true,
                'data' => $assetDesposal
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        
        if(!$model){
            return [
                'success' => false,
                'message' => "Assest Desposal not found"
            ];
        }
        try {
            DB::beginTransaction();
            $model->update([
                'bank_account_id' => $data['bank_account_id'],
                'asset_id' => $data['asset_id'],
                'cheque_number' => $data['cheque_number'], 
                'date' =>  formatDateYmd($data['date']),
                'cheque_amount' => $data['cheque_amount'], 
                'cost_of_sale' => $data['cost_of_sale'], 
                'description'          => $data['description'],
                'updated_by_id'    => Auth::id(),
            ]);

            $model->chequable()->update([
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'presenting_date' => formatDateYmd($data['presenting_date']),
                'updated_by_id' => Auth::id(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'Asset/Assets-Desposals');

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

            DB::commit();
            return [
                'success' => true,
                'data' => $model
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    public function updateAssetDesposalStatus($id,$status){
        try {
            $assetDesposal = $this->model->where('id', $id)
            ->with(['bank_account','other_bank_payment_items'])
            ->first();
           if ($assetDesposal->id == $id && $assetDesposal->status == 'APPROVED') {
                return [
                    'success' => false,
                    'message' => "Other Bank Payment already approved"
                ];
           }

            $total_debit = collect($assetDesposal->other_bank_payment_items)->sum('amount');
            $total_credit = $assetDesposal->total_amount;

           
            if ($total_debit != $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }

            DB::beginTransaction();
           
                $assetDesposal->update([
                    'status'       => 'POSTED',
                    'approved_by_id' => Auth::id(),
                    'updated_by_id'    => Auth::id(),
                    'updated_at'       => now(),
                ]);

                $transaction = Transaction::create([
                    'company_id' => Auth::user()->company_id,
                    'transactionable_id' => $assetDesposal->id,
                    'transactionable_type' => AssetDesposal::class,
                    'date' => $assetDesposal->date,
                    'created_by_id'    => Auth::id(),
                    'updated_by_id'    => Auth::id(),
                ]);
    
                 // vendor transaction
                 TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $assetDesposal->bank_account->id,
                    'amount' => $assetDesposal->total_amount,
                    'type' => 'CREDIT',
                    'description' => $assetDesposal->description,
                    'reference' => $assetDesposal->code,
                ]);
                // category transaction
                foreach ($assetDesposal->other_bank_payment_items as $AssetDesposalItem) {
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'chart_of_account_id' => $AssetDesposalItem->account->id,
                        'amount' => $AssetDesposalItem->amount,
                        'type' => 'DEBIT',
                        'description' => $assetDesposal->description,
                        'reference' => $assetDesposal->code,
                    ]);
                }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return $assetDesposal;
    }
    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }
}
