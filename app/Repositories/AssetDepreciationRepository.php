<?php

namespace App\Repositories;

use App\Models\Asset;
use App\Models\AssetDepreciation;
use App\Models\AssetDepreciationItem;
use App\Models\ChartOfAccount;
use App\Models\JournalVoucher;
use App\Repositories\Interfaces\AssetDepreciationRepositoryInterface;
use Carbon\Carbon;
use Exception;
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
        return $this->model->with([
            'creator',
            'approver',
            'assetDepreciationItems.asset.assetExpenseAccount',
            'assetDepreciationItems.journalVoucher:id,code,date',
            'assetDepreciationItems.asset.asseetAccumulatedDepreciationAccount',
        ])->findOrFail($id);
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
                    'current_asset_cost' => $item['current_asset_cost'],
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
                        'current_asset_cost' => $assetItem['current_asset_cost'],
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

    public function post($id)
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

            $jvRepo = new JournalVoucherRepository(new JournalVoucher);

            // category transaction
            foreach ($assetDepreciation->assetDepreciationItems as $assetDepreciationItem) {
                $asset = $assetDepreciationItem->asset;
                // throw error if depreciation acoount not exists oon item
                if (is_null($asset->depreciation_account_id)) {
                    throw new Exception("Depreciation account missing on Asset ID {$asset->id} Name {$asset->name}");
                }
                // throw error if expense account not exists on item
                if (is_null($asset->expense_account_id)) {
                    throw new Exception("Expensence account missing on Asset ID {$asset->id} Name {$asset->name}");
                }
                $jvData = [
                    'date' => now(),
                    'refrence_number' => $assetDepreciation->code." ({$assetDepreciationItem->id})",
                    'type' => 'JOURNAL_VOUCHER',
                    'description' => "Depreciation posted for Asset ID {$asset->id} Name {$asset->name}",
                    'accounts' => [
                        [
                            'account_id' => $asset->depreciation_account_id,
                            'credit_amount' => $assetDepreciationItem->current_depreciation,
                            'debit_amount' => null,
                            'type' => 'CREDIT',
                        ],
                        [
                            'account_id' => $asset->expense_account_id,
                            'credit_amount' => null,
                            'debit_amount' => $assetDepreciationItem->current_depreciation,
                            'type' => 'DEBIT',
                        ],
                    ],
                ];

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

                $asset->update([
                    'accumulated_depreciation' => $asset->accumulated_depreciation + $assetDepreciationItem->current_depreciation,
                ]);
                $assetDepreciationItem->update([
                    'journal_voucher_id' => $jv->id,
                ]);
            }

            $assetDepreciation->update([
                'status' => 'POSTED',
                'approvel_date' => now(),
                'approved_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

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
                'message' => $e->getMessage().' at line '.$e->getLine(),
            ];
        }

        return $assetDepreciation;
    }

    public function unpost($id)
    {
        try {
            $assetDepreciation = $this->model->findOrFail($id);
            if ($assetDepreciation->status !== 'POSTED') {
                return [
                    'success' => false,
                    'message' => 'Asset Depreciation is not posted.',
                ];
            }

            DB::beginTransaction();

            // category transaction
            foreach ($assetDepreciation->assetDepreciationItems as $assetDepreciationItem) {
                $asset = $assetDepreciationItem->asset;
                $assetDepreciationItem->load('journalVoucher');
                $assetItemJv = $assetDepreciationItem->journalVoucher;
                $assetItemJv->delete();

                $asset->update([
                    'accumulated_depreciation' => $asset->accumulated_depreciation - $assetDepreciationItem->current_depreciation,
                ]);
                $assetDepreciationItem->update([
                    'journal_voucher_id' => null,
                ]);
            }

            $assetDepreciation->update([
                'status' => 'PENDING',
                'approvel_date' => now(),
                'approved_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Asset Depreciation un posted successfully.',
                'data' => $assetDepreciation,
            ];
        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => $e->getMessage().' at line '.$e->getLine(),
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
                        'current_asset_cost' => $assetItem->cost,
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

    public function getDepreciationScheduleReport()
    {
        $depreciationIds = request()->get('depreciation_ids');

        $data = AssetDepreciationItem::when($depreciationIds, function ($query) use ($depreciationIds) {
            $query->whereIn('asset_depreciation_id', $depreciationIds);
        })->with(['asset'])->get();

        return [
            'success' => true,
            'message' => 'Depreeciation schedule data.',
            'data' => $data,
        ];
    }
}
