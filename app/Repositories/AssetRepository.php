<?php

namespace App\Repositories;

use App\Models\Asset;
use App\Models\ChartOfAccount;
use App\Repositories\Interfaces\AssetRepositoryInterface;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssetRepository implements AssetRepositoryInterface
{
    protected $model;

    public function __construct(Asset $model)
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
        $assets = $this->model::CompanyFilter()
            ->with('attachment', 'reason')
            ->with(['latestDepreciation'])
            ->latest()
            ->filter(request(['search']))
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()->paginate($row)->appends(request()->query());

        return $assets;
    }

    public function find($id)
    {
        return $this->model->with([
            'attachment',
            'reason',
            'assetClass',
            'custodian',
            'employee',
            'department',
            'location',
            'purchaseVoucher',
            'desposal',
            'vehicleMake',
            'vehicleModel',
            'vehicleType',
            'assetAccount',
            'asseetAccumulatedDepreciationAccount',
            'assetExpenseAccount',
            'assetDepreciationItems.assetDepreciation',

        ])
            ->findOrFail($id);
    }

    public function create(array $data)
    {
        $code_response = generateCode('assets', 'ASSET');

        try {
            DB::beginTransaction();
            $asset = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'class_id' => $data['class_id'],
                'location_id' => $data['location_id'],
                'department_id' => $data['department_id'],
                'description' => $data['description'],
                'serial_number' => $data['serial_number'],
                'color' => $data['color'] ?? null,
                'registration_date' => formatDateYmd($data['registration_date']),
                'acquisition_date' => formatDateYmd($data['acquisition_date']),
                'in_service_date' => formatDateYmd($data['in_service_date']),
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'depreciation_rate' => $data['depreciation_rate'],
                'cost' => $data['cost'],
                'accumulated_depreciation' => $data['accumulated_depreciation'],
                'asset_type' => $data['asset_type'],
                'condition' => $data['condition'],
                'asset_status' => $data['status'],
                'purchase_voucher_id' => $data['purchase_voucher_id'] ?? null,
                'vehicle_make_id' => $data['vehicle_make_id'] ?? null,
                'vehicle_model_id' => $data['vehicle_model_id'] ?? null,
                'vehicle_type_id' => $data['vehicle_type_id'] ?? null,
                'custodian_id' => $data['custodian_id'] ?? null,
                'employee_id' => $data['employee_id'] ?? null,
                'agreement_number' => $data['agreement_number'] ?? null,
                'asset_account_id' => $data['asset_account_id'],
                'depreciation_account_id' => $data['depreciation_account_id'],
                'expense_account_id' => $data['expense_account_id'],
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'Asset/Images');

                $asset->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            DB::commit();

            return $asset;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function update($id, array $data)
    {
        $asset = $this->model->findOrFail($id);

        try {
            DB::beginTransaction();
            $asset->update([
                'class_id' => $data['class_id'],
                'location_id' => $data['location_id'],
                'department_id' => $data['department_id'],
                'description' => $data['description'],
                'serial_number' => $data['serial_number'],
                'color' => $data['color'] ?? null,
                'registration_date' => formatDateYmd($data['registration_date']),
                'acquisition_date' => formatDateYmd($data['acquisition_date']),
                'in_service_date' => formatDateYmd($data['in_service_date']),
                'depreciation_rate' => $data['depreciation_rate'],
                'cost' => $data['cost'],
                'accumulated_depreciation' => $data['accumulated_depreciation'],
                'asset_type' => $data['asset_type'],
                'condition' => $data['condition'],
                'asset_status' => $data['status'],
                'purchase_voucher_id' => $data['purchase_voucher_id'] ?? null,
                'vehicle_make_id' => $data['vehicle_make_id'] ?? null,
                'vehicle_model_id' => $data['vehicle_model_id'] ?? null,
                'vehicle_type_id' => $data['vehicle_type_id'] ?? null,
                'custodian_id' => $data['custodian_id'] ?? null,
                'employee_id' => $data['employee_id'] ?? null,
                'agreement_number' => $data['agreement_number'] ?? null,
                'asset_account_id' => $data['asset_account_id'],
                'depreciation_account_id' => $data['depreciation_account_id'],
                'expense_account_id' => $data['expense_account_id'],
                'updated_by_id' => Auth::id(),
            ]);

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'payments/other-bank-payments');

                // Check if attachment exists
                if ($asset->attachment) {
                    // update existing attachment
                    $asset->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    // create new attachment
                    $asset->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }
            DB::commit();

            return $asset;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();

        return $model;
    }

    public function getAssets()
    {
        if (! request()->has('asset_accounts') && ! request('asset_accounts')) {
            $assets = $this->model->CompanyFilter()->where('status', 'APPROVED')
                ->when(request('dont_have_desposal'), function ($query) {
                    if (request()->has('dont_have_desposal') == 'true') {
                        $query->doesntHave('desposal');
                    }

                    return $query;
                })
                ->when(request()->has('with_asset_id'), function ($query) {
                    if (request('with_asset_id')) {
                        $query->orWhere('id', request('with_asset_id'));
                    }

                    return $query;
                })
                ->get();

            return $assets;
        }

        $asset_accounts = ChartOfAccount::CompanyFilter()->whereHas('asset')->get();

        return $asset_accounts;

    }

    public function getClassWiseAssets()
    {
        $class_ids = request()->class_ids;
        $assets = Asset::filterByDate(request()->all(), 'acquisition_date')
            ->whereIn('class_id', $class_ids)
            ->with('desposal')
            ->get();

        return $assets;
    }

    public function getAccountWiseAssets()
    {
        $account_ids = request()->account_ids;
        $assets = Asset::filterByDate(request()->all(), 'acquisition_date')
            ->whereIn('asset_account_id', $account_ids)
            ->with('desposal')
            ->get();

        return $assets;
    }

    public function getVehicleAssetsAging()
    {
        $assets = Asset::filterByDate(request()->all(), 'acquisition_date')
            ->where('Asset_type', 'VEHICLE')
            ->with(['vehicleMake:id,name', 'vehicleModel:id,name'])
            ->get();

        return $assets;
    }

    public function getDisposedAssets()
    {
        // TODO : To be changed later on
        $class_ids = request()->class_ids;
        $assets = Asset::filterByDate(request()->all(), 'acquisition_date')
            ->whereIn('class_id', $class_ids)
            ->with('desposal')
            ->get();

        return $assets;
    }

    public function getAssetsOnCombinedCriteria()
    {
        $account_ids = request()->account_ids;
        $class_ids = request()->class_ids;
        $custodian_ids = request()->custodian_ids;
        $deparment_ids = request()->deparment_ids;
        $location_ids = request()->location_ids;

        $assets = Asset::filterByDate(request()->all(), 'acquisition_date')
            ->when($account_ids, function ($query) use ($account_ids) {
                $query->whereIn('asset_account_id', $account_ids);
            })
            ->when($class_ids, function ($query) use ($class_ids) {
                $query->whereIn('class_id', $class_ids);
            })
            ->when($custodian_ids, function ($query) use ($custodian_ids) {
                $query->whereIn('custodian_id', $custodian_ids);
            })
            ->when($deparment_ids, function ($query) use ($deparment_ids) {
                $query->whereIn('department_id', $deparment_ids);
            })
            ->when($location_ids, function ($query) use ($location_ids) {
                $query->whereIn('location_id', $location_ids);
            })
            ->with('desposal')
            ->get();

        return $assets;
    }

    public function approveAsset($id)
    {
        try {
            $asset = $this->model->where('id', $id)->first();

            DB::beginTransaction();

            $asset->update([
                'status' => 'APPROVED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);

            DB::commit();

            return [
                'success' => true,
                'asset' => $asset,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
