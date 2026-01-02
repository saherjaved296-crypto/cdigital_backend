<?php

namespace App\Repositories;

use App\Models\Asset;
use App\Models\AssetDesposal;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Repositories\Interfaces\AssetDesposalRepositoryInterface;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
        $status = request()->get('status', '');
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }
        $AssetDesposals = $this->model::CompanyFilter()
            ->with('asset', 'bankAccount', 'company', 'attachment', 'reason')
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
        $AssetDesposal = $this->model->with('bankAccount', 'asset.assetAccount', 'asset.assetExpenseAccount', 'asset.asseetAccumulatedDepreciationAccount', 'createdBy', 'chequable', 'approved_by', 'attachment')
            ->when(is_numeric($id), function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($searchCode, function ($query) use ($searchCode) {
                $query->orWhere('code', $searchCode);
            })
            ->first();

        if (! $AssetDesposal) {
            return [
                'success' => false,
                'message' => 'Asset not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $AssetDesposal,
        ];
    }

    public function create(array $data)
    {
        $code_response = generateCode('asset_desposals', 'ADV');

        try {
            DB::beginTransaction();
            // Create Purchase Voucher
            $assetDesposal = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'asset_id' => $data['asset_id'],
                'cost_of_sale' => $data['cost_of_sale'],
                'proceed_amount' => $data['proceed_amount'],
                'description' => $data['description'],
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'date' => formatDateYmd($data['date']),
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'cheque_amount' => $data['cheque_amount'],

                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            $assetDesposal->chequable()->create([
                'company_id' => Auth::user()->company_id,
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'cheque_amount' => $data['cheque_amount'],
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'Assest/Assets-Desposals');

                $assetDesposal->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            DB::commit();

            return [
                'success' => true,
                'data' => $assetDesposal,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);

        if (! $model) {
            return [
                'success' => false,
                'message' => 'Assest Desposal not found',
            ];
        }
        try {
            DB::beginTransaction();
            $model->update([
                'bank_account_id' => $data['bank_account_id'],
                'asset_id' => $data['asset_id'],
                'cheque_number' => $data['cheque_number'],
                'date' => formatDateYmd($data['date']),
                'cheque_amount' => $data['cheque_amount'],
                'cost_of_sale' => $data['cost_of_sale'],
                'proceed_amount' => $data['proceed_amount'],
                'description' => $data['description'],
                'updated_by_id' => Auth::id(),
            ]);

            $model->chequable()->update([
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'updated_by_id' => Auth::id(),
            ]);

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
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
                'data' => $model,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function postAssetDesposal($assetDesposalId, $categoryAccountId)
    {

        try {
            $assetDesposal = $this->model->where('id', $assetDesposalId)->first();

            $asset = Asset::where('id', $assetDesposal->asset_id)->first();

            // $total_debit = collect($assetDesposal->other_bank_payment_items)->sum('amount');
            // $total_credit = $assetDesposal->total_amount;

            // if ($total_debit != $total_credit) {
            //     return [
            //         'success' => false,
            //         'message' => "Debit amount and Credit amount must be equal."
            //     ];
            // }

            DB::beginTransaction();

            $assetDesposal->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $assetDesposal->id,
                'transactionable_type' => AssetDesposal::class,
                'date' => $assetDesposal->date,
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            // asset transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $asset->asset_account_id,
                'amount' => $assetDesposal->cost_of_sale,
                'type' => 'CREDIT',
                'description' => $assetDesposal->description,
                'reference' => $assetDesposal->code,
            ]);

            // bank transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $assetDesposal->bank_account_id,
                'amount' => $assetDesposal->cheque_amount,
                'type' => 'DEBIT',
                'description' => $assetDesposal->description,
                'reference' => $assetDesposal->code,
            ]);

            // Profit Loss Account
            if ($assetDesposal->cheque_amount != $assetDesposal->cost_of_sale) {
                $difference = abs($assetDesposal->cheque_amount - $assetDesposal->cost_of_sale);
                $type = $assetDesposal->cheque_amount > $assetDesposal->cost_of_sale ? 'CREDIT' : 'DEBIT';

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $categoryAccountId,
                    'amount' => $difference,
                    'type' => $type,
                    'description' => $assetDesposal->description,
                    'reference' => $assetDesposal->code,
                ]);
            }

            DB::commit();

            return [
                'success' => true,
                'assetDesposal' => $assetDesposal,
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
