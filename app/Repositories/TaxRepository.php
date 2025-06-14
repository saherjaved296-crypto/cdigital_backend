<?php

namespace App\Repositories;

use App\Models\Tax;
use App\Repositories\Interfaces\TaxRepositoryInterface;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
class TaxRepository implements TaxRepositoryInterface
{
    protected $model;

    public function __construct(Tax $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }

        $taxes =  $this->model::CompanyFilter()->filter(request(['search'])))->latest()->paginate($row)->appends(request()->query());

        return $taxes;
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }
    public function create(array $data)
    {
        DB::beginTransaction();
        try {

            // Create Project
            $record = $this->model->create([
                'company_id'            => Auth::user()->company_id,
                'company_tax_account_id'   => $data['company_tax_account_id'],
                'vendor_tax_account_id'   => $data['vendor_tax_account_id'],
                'name'            => $data['name'],
                'type'            => $data['type']=='Percentage'?'PERCENTAGE':'FIXED_AMOUNT',
                'percentage'            => $data['percentage'],
                'fixed_amount'            => $data['fixed_amount'],
                'from_date' => formatDateYmd($data['from_date']),
                'to_date'   => formatDateYmd($data['to_date']),
                'description'   => $data['description'],
                'status'   => 'ACTIVE',
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            DB::commit();
            return $record;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        DB::beginTransaction();
        try {
            // Update TAx
            $model->update([
                'name'            => $data['name'],
                'company_tax_account_id'   => $data['company_tax_account_id'],
                'vendor_tax_account_id'   => $data['vendor_tax_account_id'],
                'type'            => $data['type']=='Percentage'?'PERCENTAGE':'FIXED_AMOUNT',
                'percentage'            => $data['percentage'],
                'fixed_amount'            => $data['fixed_amount'],
                'from_date' => formatDateYmd($data['from_date']),
                'to_date'   => formatDateYmd($data['to_date']),
                'description'   => $data['description'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);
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

    public function getTaxes($id)
    {
        return $this->model->whereHas('purchaseRequisitionItems', function ($query) use ($id) {
            $query->where('purchase_requisition_id', $id);
        })->with(['purchaseRequisitionItems' => function ($query) use ($id) {
            $query->where('purchase_requisition_id', $id);
        }])->get()->map(function ($item) {
            $item->tax_total = $item->purchaseRequisitionItems->sum(function ($item) {
                return (float) $item->tax_amount;
            });
            return $item;
        });
    }

}
