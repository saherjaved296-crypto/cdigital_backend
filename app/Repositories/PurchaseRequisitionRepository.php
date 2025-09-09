<?php

namespace App\Repositories;

use App\Models\PurchaseOrderItem;
use Illuminate\Support\Facades\DB;
use App\Services\Base64FileUploader;
use App\Models\PurchaseRequisition;
use Illuminate\Support\Facades\Auth;
use App\Models\PurchaseRequisitionItem;
use App\Models\PurchaseRequisitionSite;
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
        $status =  request()->get('status', '');
        return $this->model
            ->CompanyFilter()
            ->when($search, function ($query) use ($search) {
                $query->where('pr_no', 'LIKE', "%{$search}%")
                        ->where('requisition_date', 'LIKE', "%{$search}%");
            })
             ->when($status, function ($query) use ($status) {
                    $query->where('status', $status);
            })
            ->with(['project', 'site', 'purchaseRequisitionItems', 'attachment', 'reason'])->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        $searchCode = request('pr_no');
        $purchaseRequisition = $this->model->with(
            'purchaseRequisitionItems.purchaseOrderItem.purchaseQuotationItem.ProjectBoqItem.item',
            'purchaseRequisitionItems.purchaseOrderItem.purchaseQuotationItem.item',
            'project',
            'purchaseRequisitionItems.tax',
            'purchaseRequisitionSites',
            'purchaseOrder.purchaseOrderItems.purchaseQuotationItem.ProjectBoqItem.item',
            'purchaseOrder.purchaseOrderItems.tax',
            'vendor',
            'attachment',
            'createdBy',
            'approvedBy'
        )
        ->when(is_numeric($id), function ($query) use ($id) {
            $query->where('id', $id);
        })
        ->when($searchCode, function ($query) use ($searchCode) {
            $query->orWhere('pr_no', $searchCode);
        })
        ->first();

        if(!$purchaseRequisition){
            return [
            'success' => false,
            'message' => 'Purchase Requisition not found.'
            ];
        }
        return [
                'success' => true,
                'data' => $purchaseRequisition
        ];
        
    }


    public function create(array $data)
    {
        $current_year = date('y');
        $code = generateVoucherCode('purchase_requisitions', 'pr_no', 11, 'PR-', $current_year);

        // return [
        //         'success' => false,
        //         'message' => $data
        //     ];s
        try {
            DB::beginTransaction();

            // Create Purchase Requisition
            $purchaseRequisition = $this->model->create([
                'company_id'       => Auth::user()->company_id,
                'pr_no'            => $code ?? null,
                'requisition_date' => formatDateYmd($data['requisition_date']),
                'requisition_type_id' => $data['requisition_type_id'],
                'project_id'       => $data['project_id'],
                'purchase_order_id'          => $data['purchase_order_id'],
                'vendor_id'          => $data['vendor_id'],
                'total_amount'          => $data['total_amount'],
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);


            // Prepare Purchase Requisition Sites for Bulk Insert
            $sites = [];
             if (!empty($data['purchase_requisition_sites'])) {
                foreach ($data['purchase_requisition_sites'] as $site){
                    $sites[] = [
                        'purchase_requisition_id' => $purchaseRequisition->id,
                        'site_id' => $site['site_id'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                PurchaseRequisitionSite::insert($sites);
            }




            if($data['purchase_order_id']){
                $purchaseOrder = $purchaseRequisition->purchaseOrder;
                $purchaseOrder->update([
                    'paid_amount' => $data['total_amount'] + $purchaseOrder->paid_amount,
                ]);
            }


            // Prepare Purchase Requisition Items for Bulk Insert
            $items = [];

            if (!empty($data['purchase_requisition_items'])) {
                foreach ($data['purchase_requisition_items'] as $item) {
                    // Subtract quantity 
                    $orderItem = PurchaseOrderItem::find($item['purchase_order_item_id']);
                    if ($orderItem) {

                        if ($orderItem->remaining_quantity < $item['quantity']) {
                            return [
                                'success' => false,
                                'message' => "Item's Requested quantity exceeds item's remaining quantity"
                            ];
                        }

                        $newQty = $orderItem->remaining_quantity - $item['quantity'];
                        $orderItem->update([
                            'remaining_quantity' => $newQty
                        ]);
                    }
                    $items[] = [
                        'purchase_requisition_id' => $purchaseRequisition->id,
                        'purchase_order_item_id' => $item['purchase_order_item_id'],
                        'tax_id' => $orderItem->tax_id,
                        'amount'                => $item['amount'],
                        'tax_amount'                => $item['quantity'] * $orderItem->unit_tax_amount,
                        'quantity'                => $item['quantity'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                PurchaseRequisitionItem::insert($items);
            }


            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'purchases/requisitions');

                $purchaseRequisition->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }
            DB::commit();
            return [
                'success' => true,
                'purchaseRequisition' => $purchaseRequisition
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function approve($id)
    {
        $model = $this->model->findOrFail($id);
        try {
            DB::beginTransaction();

            if ($model->status == 'PENDING') {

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
        // dd('sdklf');
        $purchaseRequisition = $this->model->findOrFail($id);
        if( !$purchaseRequisition) {
            return [
                'success' => false,
                'message' => 'Purchase Requisition not found.'
            ];
        }
        if ($purchaseRequisition->status == 'APPROVED') {
            return [
                'success' => false,
                'message' => "Purchase Requisition already approved, cannot be updated."
            ];
        }
        try {
            DB::beginTransaction();

            
            if($data['purchase_order_id']){
                $exsitingPaidAmount = $purchaseRequisition->purchaseOrder->paid_amount - $purchaseRequisition->total_amount;
                $exsitingPaidAmount += $data['total_amount'];
                $purchaseOrder = $purchaseRequisition->purchaseOrder;
                $purchaseOrder->update([
                    'paid_amount' => $exsitingPaidAmount,
                ]);
            }

            $purchaseRequisition->update([
                'company_id'       => Auth::user()->company_id,
                'requisition_date' => formatDateYmd($data['requisition_date']),
                'requisition_type_id'          => $data['requisition_type_id'] ?? null,
                'project_id'       => $data['project_id'] ?? null,
                'purchase_order_id'          => $data['purchase_order_id'],
                'vendor_id'          => $data['vendor_id'],
                'total_amount'          => $data['total_amount'],
                'description'          => $data['description'],
                'created_by_id'           => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Requisition Sites for Bulk Insert
            $sites = [];
             if (!empty($data['purchase_requisition_sites'])) {

                PurchaseRequisitionSite::where('purchase_requisition_id', $id)->delete();
                foreach ($data['purchase_requisition_sites'] as $site){
                    $sites[] = [
                        'purchase_requisition_id' => $purchaseRequisition->id,
                        'site_id' => $site['site_id'],
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                PurchaseRequisitionSite::insert($sites);
            }

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'purchases/requisitions');

                // Check if attachment exists
                if ($purchaseRequisition->attachment) {
                    // update existing attachment
                    $purchaseRequisition->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    // create new attachment
                    $purchaseRequisition->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }



            // Prepare Purchase Requisition Items for Bulk Insert
            $items = [];

            if (!empty($data['purchase_requisition_items'])) {

                PurchaseRequisitionItem::where('purchase_requisition_id', $id)->delete();

                foreach ($data['purchase_requisition_items'] as $item) {

                    // Subtract quantity 
                    $orderItem = PurchaseOrderItem::find($item['purchase_order_item_id']);

                    if ($orderItem) {
                        $newQty = $orderItem->remaining_quantity + $orderItem->quantity - $item['quantity'];
                        $orderItem->update([
                            'remaining_quantity' => $newQty
                        ]);
                    }

                    $items[] = [
                        'purchase_requisition_id' => $id,
                        'purchase_order_item_id' => $item['purchase_order_item_id'],
                        'tax_id' => $orderItem->tax_id,
                        'amount'                => $item['amount'],
                        'tax_amount'                => $item['quantity'] * $orderItem->unit_tax_amount,
                        'quantity'                => $item['quantity'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                PurchaseRequisitionItem::insert($items);
            }
            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'purchases/requisitions');

                $purchaseRequisition->attachment()->update([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }
            DB::commit();
            return [
                'success' => true,
                'purchaseRequisition' => $purchaseRequisition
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

    public function getRequisitions()
    {
        return $this->model
            ->when(request()->has('vendor_id'), function ($query) {
                $query->where('vendor_id', request()->string('vendor_id'));
            })
            ->when(request()->has('dont_have_pv'), function ($query) {
                $query->whereDoesntHave('purchaseVoucher');
            })
            ->when(request()->has('dont_have_obpv'), function ($query) {
                if (request()->has('dont_have_obpv'))
                    $query->whereDoesntHave('otherBankPaymentVoucher')->whereNull('vendor_id');
            })
            ->when(request()->has('requisition_id'), function ($query) {
                $query->orWhere('id', request()->string('requisition_id'));
            })
            ->when(request()->has('type'), function ($query) {
                $query->whereHas('type', function ($subQuery) {
                    $subQuery->where('type', request()->string('type'));
                });
            })
            ->where('status', 'APPROVED')
            ->with('purchaseRequisitionSites')->get();
    }
}
