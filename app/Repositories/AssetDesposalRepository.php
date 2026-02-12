<?php

namespace App\Repositories;

use App\Models\Asset;
use App\Models\AssetDesposal;
use App\Models\ChartOfAccount;
use App\Models\JournalVoucher;
use App\Repositories\Interfaces\AssetDesposalRepositoryInterface;
use App\Services\Base64FileUploader;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        $AssetDesposal = $this->model->with([
            'bankAccount:id,name,account_number',
            'asset.assetAccount:id,name,account_number',
            'asset.assetExpenseAccount:id,name,account_number',
            'asset.assetAccumulatedDepreciationAccount:id,name,account_number',
            'createdBy:id,first_name,last_name',
            'chequable',
            'approved_by:id,first_name,last_name',
            'attachment',
            'journalVoucher:id,company_id,code',
        ])->when(is_numeric($id), function ($query) use ($id) {
            $query->where('id', $id);
        })->when($searchCode, function ($query) use ($searchCode) {
            $query->orWhere('code', $searchCode);
        })->first();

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
                'type' => 'DEBIT',
                'chequable_date' => formatDateYmd($data['date']),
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
                'message' => 'Asset Disposal not found',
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
                'type' => 'DEBIT',
                'chequable_date' => formatDateYmd($data['date']),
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

    public function postAssetDesposal($assetDesposalId)
    {
        try {
            $assetDisposal = $this->model->where('id', $assetDesposalId)->first();
            if (! $assetDisposal) {
                return [
                    'success' => false,
                    'message' => 'No Asset disposal found with given ID.',
                ];
            } else {
                $assetDisposal->load(['asset', 'bankAccount']);
            }
            $profitLossAccount = ChartOfAccount::whereHas('accountCategory', function ($query) {
                $query->where('name', 'Profit Loss');
            })->first();
            if (! $profitLossAccount) {
                return [
                    'success' => false,
                    'message' => 'No A/c found with category name : "Profit Loss".',
                ];
            }
            $jvRepo = new JournalVoucherRepository(new JournalVoucher);
            $asset = $assetDisposal->asset;
            $asset->load(['assetAccount', 'assetExpenseAccount', 'assetAccumulatedDepreciationAccount']);

            DB::beginTransaction();

            $type = $assetDisposal->proceed_amount > $assetDisposal->cost_of_sale ? 'CREDIT' : 'DEBIT';
            $profitLoss = abs($assetDisposal->proceed_amount - $assetDisposal->cost_of_sale);

            $jvData = [
                'date' => now()->format('Y-m-d'),
                'refrence_number' => $assetDisposal->code,
                'type' => 'JOURNAL_VOUCHER',
                'description' => "Asset disposal posted for Asset ID {$asset->id} Name {$asset->description}",
                'accounts' => [
                    // Bank Account
                    [
                        'account_id' => $assetDisposal->bankAccount->id,
                        'credit_amount' => null,
                        'debit_amount' => $assetDisposal->proceed_amount,
                        'type' => 'DEBIT',
                    ],
                    // Asset Account
                    [
                        'account_id' => $asset->assetAccount->id,
                        'credit_amount' => $asset->cost,
                        'debit_amount' => null,
                        'type' => 'CREDIT',
                    ],
                    // Accumulated Depreciation Account
                    [
                        'account_id' => $asset->assetAccumulatedDepreciationAccount->id,
                        'credit_amount' => null,
                        'debit_amount' => $asset->accumulated_depreciation,
                        'type' => 'DEBIT',
                    ],
                    // Profit/Loss Account

                ],
            ];
            if ($profitLoss > 0) {
                $jvData['accounts'][] = [
                    'account_id' => $profitLossAccount->id,
                    'credit_amount' => $type === 'CREDIT' ? $profitLoss : null,
                    'debit_amount' => $type === 'DEBIT' ? $profitLoss : null,
                    'type' => $type,
                ];
            }
//            Log::info($jvData);
            // create JV (throw error if failed)
            $result = $jvRepo->create('JOURNAL_VOUCHER', $jvData);
            if (! $result['success']) {
                throw new Exception(
                    $result['message']
                );
            }
            // Get newly created JV and Post using jvRepositorys
            $jv = $result['journalVoucher'];
            $result = $jvRepo->postjournalVoucher('JOURNAL_VOUCHER', $jv->id, []);

            // Through error if failed
            if (! $result['success']) {
                throw new Exception(
                    $result['message']
                );
            }

            $assetDisposal->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
                'approved_date' => now(),
                'journal_voucher_id' => $jv->id,
            ]);

            DB::commit();

            return [
                'success' => true,
                'assetDisposal' => $assetDisposal,
                'message' => 'Asset disposal has been posted successfully',
            ];

        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'success' => false,
                'assetDisposal' => $assetDisposal,
                'message' => $e->getMessage().' at line '.$e->getLine(),
            ];
        }
    }

    public function unpostAssetDisposal($assetDisposalId)
    {
        try {
            $assetDisposal = $this->model->where('id', $assetDisposalId)->first();
            if (! $assetDisposal) {
                return [
                    'success' => false,
                    'message' => 'No Asset disposal found with given ID.',
                ];
            }
            if ($assetDisposal->status !== 'POSTED') {
                return [
                    'success' => false,
                    'message' => 'Asset disposal is not in posted state.',
                ];
            }

            DB::beginTransaction();
            $assetDisposal->load('journalVoucher');
            $jv = $assetDisposal->journalVoucher;

            if ($jv) {
                $jv->delete();
                Log::info('jv removed');
            }

            $assetDisposal->update([
                'status' => 'PENDING',
                'approved_by_id' => null,
                'updated_by_id' => Auth::id(),
                'approved_date' => null,
                'journal_voucher_id' => null,
            ]);

            DB::commit();

            return [
                'success' => true,
                'assetDisposal' => $assetDisposal,
                'message' => 'Asset disposal has been posted successfully',
            ];

        } catch (Exception $exc) {
            DB::rollBack();

            return [
                'success' => false,
                'assetDisposal' => null,
                'message' => $exc->getMessage().' at line '.$exc->getLine(),
            ];
        }
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();

        return $model;
    }
}
