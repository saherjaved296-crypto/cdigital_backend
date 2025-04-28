<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use App\Models\PurchaseRequisition;
use Illuminate\Support\Facades\Auth;
use App\Models\PurchaseRequisitionItem;
use App\Repositories\Interfaces\PurchaseRequisitionRepositoryInterface;

class PurchaseRequisitionRepository implements PurchaseRequisitionRepositoryInterface
{
    protected $model;

    public function __construct(PurchaseRequisition $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        return $this->model
        ->when($search, function ($query) use ($search) {
            $query->where('title', 'LIKE', "%{$search}%");
        })
        ->with(['project', 'site', 'purchaseRequisitionItems'])->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->with(
        'project','purchaseOrder.purchaseOrderItems.purchaseQuotationItem.ProjectBoqItem.item','purchaseOrder.purchaseOrderItems.tax', 'vendor', 'createdBy', 'approvedBy')->findOrFail($id);
    }


    public function create(array $data)
    {
        $current_year = date('y');
        $code = generateVoucherCode('purchase_requisitions', 'pr_no', 11, 'PR-', $current_year);

        // return $data;
        try {
            DB::beginTransaction();

            // Create Purchase Requisition
            $purchaseRequisition = $this->model->create([
                'company_id'       => Auth::user()->company_id,
                'pr_no'            => $code ?? null,
                'requisition_date' => formatDateYmd($data['requisition_date']),
                'requisition_type_id' => $data['requisition_type_id'],
                'project_id'       => $data['project_id'],
                'project_site_id'          => $data['project_site_id'],
                'purchase_order_id'          => $data['purchase_order_id'],
                'vendor_id'          => $data['vendor_id'],
                'total_amount'          => $data['total_amount'],
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            DB::commit();
            return $purchaseRequisition;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function approve($id){
        $model = $this->model->findOrFail($id);
        try {
            DB::beginTransaction();
           
            if ($model->status=='PENDING') {
                
                // Update Purchase Requisition Status
                $model->update([
                    'status'       => 'APPROVED',
                    'approved_by_id' => Auth::id(),
                    'updated_by_id'    => Auth::id(),
                    'approved_date'  => now(),
                    'updated_at'       => now(),
                ]);
            }

            DB::commit();
            return $model;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        
    }
    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        
        try {
            DB::beginTransaction();

            // Update Purchase Requisition
            $model->update([
                'company_id'       => Auth::user()->company_id,
                'requisition_date' => formatDateYmd($data['requisition_date']),
                'requisition_type_id'          => $data['requisition_type_id'] ?? null,
                'project_id'       => $data['project_id'] ?? null,
                'project_site_id'          => $data['project_site_id'] ?? null,
                'purchase_order_id'          => $data['purchase_order_id'],
                'vendor_id'          => $data['vendor_id'],
                'total_amount'          => $data['total_amount'],
                'description'          => $data['description'],
                'created_by_id'           => Auth::id(),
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

    public function getRequisitions()
    {
        return $this->model
        ->when(request()->has('vendor_id'),function($query) {
            $query->where('vendor_id', request()->string('vendor_id'));
        })
        ->where('status', 'APPROVED')->get();
    }



}
