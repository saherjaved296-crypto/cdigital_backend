<?php

namespace App\Repositories;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\PurchaseOrderRepositoryInterface;

class PurchaseOrderRepository implements PurchaseOrderRepositoryInterface
{
    protected $model;

    public function __construct(PurchaseOrder $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        return $this->model
        ->when($search, function ($query) use ($search) {
            $query->where('po_number', 'LIKE', "%{$search}%");
        })->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->with('purchaseOrderItems.PurchaseQuotationItem.purchaseRequisitionItem.item')->findOrFail($id);
    }


    public function create(array $data)
    {
        $existingPurchaseOrder = $this->model->where('purchase_quotation_id', $data['quotation_id'])->first();
        
        if($existingPurchaseOrder){
            return [
                'success' => false,
                'message' => "Purchase Order for this Purchase Quotation already exists"
            ];
        }

        $current_year = date('y');
        $code = generateVoucherCode('purchase_orders', 'po_number', 11, 'PO-', $current_year);

        DB::beginTransaction();
        
        try {

            // Create Purchase Order
            $purchaseOrder = $this->model->create([
                'company_id'       => Auth::user()->company_id,
                'po_number'            => $code ?? null,
                'purchase_order_date' => formatDateYmd($data['purchase_order_date']),
                'purchase_quotation_id' => $data['quotation_id'] ?? null,
                'status'       => $data['status'] ?? null,
                'description'          => $data['description'] ?? null,
                'total_amount'            => $data['total_amount'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Order Items for Bulk Insert
            $items = [];

            if (!empty($data['purchase_order_items'])) {
                foreach ($data['purchase_order_items'] as $item) {
                    $items[] = [
                        'purchase_order_id' => $purchaseOrder->id,
                        'purchase_quotation_item_id' => $item['item_id'] ?? null,
                        'quantity'                => $item['quantity'] ?? null,
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                        'created_at'              => now(),
                        'updated_at'              => now(),
                    ];
                }
            }

            // Bulk Insert Purchase Order Items
            if (!empty($items)) {
                PurchaseOrderItem::insert($items);
            }

            DB::commit();
            return [
                'success' => true,
                'purchaseOrder' => $purchaseOrder
            ];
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

            // Update Purchase Order
            $model->update([
                'purchase_order_date' => formatDateYmd($data['purchase_order_date']),
                'description'          => $data['description'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            if (!empty($data['purchase_order_items'])) {
                
                foreach ($data['purchase_order_items'] as $item) {

                    PurchaseOrderItem::where('id', $item['purchase_order_item_id'])->update([
                        'quantity'                => $item['quantity'],
                        'updated_by_id'           => Auth::id(),
                        'updated_at'              => now(),
                    ]);
                }
            }

            DB::commit();
            return [
                'success' => true,
                'purchaseOrder' => $model
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    public function getPurchaseOrder($id){
       return  $this->model->
            with(['purchaseOrderItems.PurchaseQuotationItem.purchaseRequisitionItem.item',
                'purchaseQuotation.vendor'
            ])->findOrFail($id);
    }
    

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);

        $model->purchaseOrderItems()->delete();
        $model->delete();
        return $model;
    }

    public function approve($id){
        $model = $this->model->findOrFail($id);
        try {
            DB::beginTransaction();
           
            if ($model->status=='PENDING') {
                
                // Update Purchase Order Status
                $model->update([
                    'status'       => 'APPROVED',
                    'approved_by_id' => Auth::id(),
                    'updated_by_id'  => Auth::id(),
                    'approved_date'  => now(),
                    'updated_at'     => now(),
                ]);
            }

            DB::commit();
            return $model;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

    }

    public function getPurchaseOrders(){
        return  $this->model->get();
     }
}
