<?php

namespace App\Repositories;

use App\Models\Asset;
use App\Models\AssetDepreciation;
use App\Models\AssetDepreciationItem;
use App\Models\ChartOfAccount;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Repositories\Interfaces\AssetDepreciationRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssetDepreciationRepository implements AssetDepreciationRepositoryInterface
{
    protected $model;

    public function __construct(AssetDepreciation $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        $status = request()->get('status', '');
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }
        $AssetDepreciations = $this->model::CompanyFilter()
            ->filter(request(['search']))
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->with('assetDepreciationItems.asset')
            ->latest()
            ->paginate($row)->appends(request()->query());

        return $AssetDepreciations;
    }

    public function find($id)
    {
        return $this->model->with('assetDepreciationItems.asset.assetExpenseAccount', 'assetDepreciationItems.asset.asseetAccumulatedDepreciationAccount')->findOrFail($id);
    }

    public function create(array $data)
    {
        $code_response = generateCode('asset_depreciations', 'ADV');
        try {
            DB::beginTransaction();

            $assetDepreciation = $this->model->create([
                'company_id' => auth()->user()->company_id,
                'number' => $code_response['number'],
                'code' => $code_response['code'],
                'financial_year' => $data['financial_year'],
                'asset_account_id' => $data['asset_account_id'] ?? null,
                'description' => $data['description'],
                'date' => now(),
                'from_date' => formatDateYmd($data['from_date']),
                'to_date' => formatDateYmd($data['to_date']),
                'asset_type' => $data['asset_type'],
                'created_by_id' => auth()->id(),
            ]);

            $assetItems = [];

            foreach ($data['asset_depreciation_items'] as $item) {
                $assetItems[] = [
                    'asset_depreciation_id' => $assetDepreciation->id,
                    'asset_id' => $item['id'],
                    'written_down_value' => $item['written_down_value'],
                    'accumulated_depreciation' => $item['accumulated_depreciation'],
                    'current_depreciation' => $item['current_depreciation'],
                    'depreciation_rate' => $item['depreciation_rate'],
                    'created_by_id' => auth()->id(),
                    'updated_by_id' => auth()->id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            AssetDepreciationItem::insert($assetItems);

            DB::commit();

            return [
                'success' => true,
                'data' => $assetDepreciation,
            ];
        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => $e->getMessage() ?: 'Asset not found.',
            ];
        }
    }

    public function update($id, array $data)
    {
        DB::beginTransaction();

        try {
            $dep = $this->model->findOrFail($id);

            $dep->update([
                'asset_account_id' => $data['asset_account_id'] ?? null,
                'description' => $data['description'],
                'date' => formatDateYmd($data['date']),
                'from_date' => formatDateYmd($data['from_date']),
                'to_date' => formatDateYmd($data['to_date']),
                'asset_type' => $data['asset_type'],
                'updated_by_id' => auth()->id(),
            ]);

            foreach ($data['asset_depreciation_items'] as $assetItem) {
                AssetDepreciationItem::updateOrCreate(
                    ['id' => $assetItem['id'] ?? null],
                    [
                        'asset_depreciation_id' => $id,
                        'asset_id' => $assetItem['asset_id'],
                        'written_down_value' => $assetItem['written_down_value'],
                        'accumulated_depreciation' => $assetItem['accumulated_depreciation'],
                        'current_depreciation' => $assetItem['current_depreciation'],
                        'depreciation_rate' => $assetItem['depreciation_rate'],
                        'updated_by_id' => auth()->id(),
                    ]
                );
            }

            DB::commit();

            return [
                'success' => true,
                'data' => $this->model->with('assetDepreciationItems')->findOrFail($id),
            ];

        } catch (\Throwable $th) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => $th->getMessage(),
            ];
        }
    }

    public function postAssetDepreciation($id)
    {
        try {
            $assetDepreciation = $this->find($id);
            if ($assetDepreciation->id == $id && $assetDepreciation->status == 'POSTED') {
                return [
                    'success' => false,
                    'message' => 'Asset Depreciation already posted.',
                ];
            }

            DB::beginTransaction();

            $assetDepreciation->update([
                'status' => 'POSTED',
                'approvel_date' => now(),
                'approved_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
                'updated_at' => now(),
            ]);

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $assetDepreciation->id,
                'transactionable_type' => AssetDepreciation::class,
                'date' => $assetDepreciation->date,
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            // category transaction
            foreach ($assetDepreciation->assetDepreciationItems as $assetDepreciationItem) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $assetDepreciationItem->asset->expense_account_id,
                    'amount' => $assetDepreciationItem->current_depreciation,
                    'type' => 'DEBIT',
                    'description' => $assetDepreciation->description,
                    'reference' => $assetDepreciation->code,
                ]);
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $assetDepreciationItem->asset->depreciation_account_id,
                    'amount' => $assetDepreciationItem->current_depreciation,
                    'type' => 'CREDIT',
                    'description' => $assetDepreciation->description,
                    'reference' => $assetDepreciation->code,
                ]);

                $asset = $assetDepreciationItem->asset;
                $asset->update([
                    'accumulated_depreciation' => $asset->accumulated_depreciation + $assetDepreciationItem->current_depreciation,
                ]);
            }

            DB::commit();

            return [
                'success' => true,
                'message' => 'Asset Depreciation posted successfully.',
                'data' => $assetDepreciation,
            ];
        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => $e->getMessage() ?: 'Error posting asset depreciation.',
            ];
        }

        return $assetDepreciation;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();

        return $model;
    }

    public function calculateDepreciation()
    {
        $depreciation = [
            'code' => generateCode('asset_depreciations', 'ADV')['code'],
            'date' => '',
            'financial_year' => request('financial_year'),
            'from_date' => request('from_date'),
            'to_date' => request('to_date'),
            'asset_type' => request('asset_type'),
            'description' => '',
            'asset_account_id' => request('asset_account_id'),
            'asset_depreciation_items' => Asset::CompanyFilter()
                ->whereDoesntHave('desposal', function ($query) {
                    $query->where('status', 'APPROVED');
                })
                ->where('asset_type', request('asset_type'))
                ->when(request()->has('asset_account_id'), function ($query) {
                    return $query->where('asset_account_id', request('asset_account_id'));
                })
                ->whereDoesntHave('assetDepreciationItems', function ($query) {
                    $query->whereHas('assetDepreciation', function ($query) {
                        $query->where('from_date', formatDateYmd(request('from_date')))
                            ->where('to_date', formatDateYmd(request('to_date')));
                    });
                })
                ->get()
                ->map(function ($assetItem) {
                    $fromDate = date_create(formatDateYmd(request('from_date')));
                    $toDate = date_create(formatDateYmd(request('to_date')));
                    $inServiceDate = date_create($assetItem->in_service_date);

                    if ($inServiceDate > $toDate) {
                        $months = 0;
                    } elseif ($inServiceDate <= $fromDate) {
                        $months = 12;
                    } else {
                        $diff = date_diff($inServiceDate, $toDate);
                        $months = ($diff->y * 12) + $diff->m;

                        if ($diff->d > 0 || $months == 0) {
                            $months += 1;
                        }
                    }
                    $writtenDownValue = $assetItem->cost - $assetItem->accumulated_depreciation;

                    return [
                        'asset' => $assetItem,
                        'id' => $assetItem->id,
                        'code' => $assetItem->code,
                        'description' => $assetItem->description,
                        'serial_number' => $assetItem->serial_number,
                        'asset_depreciation_id' => null,
                        'asset_id' => $assetItem->id,
                        'cost' => $assetItem->cost,
                        'written_down_value' => $writtenDownValue,
                        'current_depreciation' => (($writtenDownValue * ($assetItem->depreciation_rate / 100)) * ($months / 12)),
                        'accumulated_depreciation' => $assetItem->accumulated_depreciation,
                        'depreciation_rate' => $assetItem->depreciation_rate,
                    ];
                })
                ->all(),
        ];

        return ['depreciation' => $depreciation];
    }

    public function getFYs()
    {
        $fys = $this->model
            ->distinct()
            ->orderBy('financial_year')
            ->pluck('financial_year')
            ->toArray();

        // prepare current FY
        $fyStartMonth = 7;
        $today = Carbon::today();

        $startYear = $today->month < $fyStartMonth
            ? $today->year - 1
            : $today->year;

        $currentFy = "{$startYear}-".($startYear + 1);

        // Add currengt if not in data
        if (! in_array($currentFy, $fys)) {
            $fys[] = $currentFy;
        }

        // Sort FYs (chronologically)
        sort($fys);
        $data = collect($fys)->map(fn ($fy) => [
            'value' => $fy,
            'title' => $fy,
        ]);

        return [
            'success' => true,
            'message' => '',
            'data' => $data,
        ];
    }

    public function getOtherAssetAccounts()
    {
        $asset_accounts = ChartOfAccount::CompanyFilter()
            ->whereHas('asset', function ($query) {
                $query->whereAssetType('OTHER');
            })->get()->map(function ($account) {
                return [
                    'value' => $account->id,
                    'title' => $account->name.' | '.$account->account_number,
                ];
            });

        return [
            'success' => true,
            'message' => '',
            'data' => $asset_accounts,
        ];
    }
}
