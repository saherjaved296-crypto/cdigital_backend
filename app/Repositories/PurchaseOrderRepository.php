<?php

namespace App\Repositories;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseQuotation;
use App\Models\PurchaseQuotationItem;
use App\Repositories\Interfaces\PurchaseOrderRepositoryInterface;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseOrderRepository implements PurchaseOrderRepositoryInterface
{
    protected $model;

    public function __construct(PurchaseOrder $model)
    {
        $this->model = $model;
    }

    public function all($data)
{
    $itemsPerPage = $data['itemsPerPage'] ?? 10;
    $status = $data['status'] ?? null;
    $search = $data['search'] ?? null;

    return $this->model
        ->CompanyFilter()

      
        ->when(!empty($data['order_type']), function ($query) use ($data) {
            $query->where('type', $data['order_type']);
        })

        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('po_number', 'LIKE', "%{$search}%")
                  ->orWhere('type', 'LIKE', "%{$search}%")
                  ->orWhereHas('purchaseQuotation', function ($subQuery) use ($search) {
                      $subQuery->where('pq_no', 'LIKE', "%{$search}%")
                               ->orWhereHas('vendor', function ($subSubQuery) use ($search) {
                                   $subSubQuery->where('name', 'LIKE', "%{$search}%");
                               });
                  });
            });
        })

        ->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })

        ->with('purchaseQuotation.vendor', 'attachment', 'reason')
        ->latest()
        ->paginate($itemsPerPage);
}

    public function find($id)
    {
        $searchCode = request('po_number');
        $purchaseOrder = $this->model->with('purchaseOrderItems.purchaseQuotationItem.ProjectBoqItem.item', 'purchaseOrderItems.purchaseQuotationItem.item', 'purchaseOrderItems.tax', 'attachment')
            ->when(is_numeric($id), function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($searchCode, function ($query) use ($searchCode) {
                $query->orWhere('po_number', $searchCode);
            })
            ->first();

        if (! $purchaseOrder) {
            return [
                'success' => false,
                'message' => 'Purchase Order not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $purchaseOrder,
        ];

    }

    public function create(array $data)
    {

        $current_year = date('y');
        $code = generateVoucherCode('purchase_orders', 'po_number', 11, 'PO-', $current_year);

        DB::beginTransaction();

        try {

         
            $purchaseOrder = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'po_number' => $code ?? null,
                'purchase_order_date' => formatDateYmd($data['purchase_order_date']),
                'purchase_delivery_date' => formatDateYmd($data['purchase_delivery_date']),
                'purchase_quotation_id' => $data['quotation_id'] ?? null,
                'status' => $data['status'] ?? null,
                'type' => $data['type'] ?? null,
                'description' => $data['payment_terms'] ?? null,
                'total_amount_with_tax' => $data['total_amount'],
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            
            $items = [];

            if (! empty($data['purchase_order_items'])) {
                $grand_total_amount_without_tax = 0;
                $count_purchase_previous = PurchaseOrder::where('purchase_quotation_id', $data['quotation_id'])->withCount('purchaseOrderItems')->first();
                $count = $count_purchase_previous ? $count_purchase_previous->purchase_order_items_count : 0;
                foreach ($data['purchase_order_items'] as $item) {
                    $grand_total_amount_without_tax += ($item['negotiated_price'] * $item['quantity']) ?? 0;
                    $items[] = [
                        'purchase_order_id' => $purchaseOrder->id,
                        'purchase_quotation_item_id' => $item['id'],
                        'quantity' => $item['quantity'],
                        'remaining_quantity' => $item['quantity'],
                        'tax_id' => $item['tax_type'] ?? null,
                        'negotiated_unit_price' => $item['negotiated_price'],
                        'tax_percent' => $item['tax_price'],
                        'unit_tax_amount' => $item['negotiated_unit_price_w_t'] - $item['negotiated_price'],
                        'negotiated_unit_price_with_tax' => $item['negotiated_unit_price_w_t'],
                        'negotiated_total_price_with_tax' => $item['negotiated_total_price_w_t'],
                        'negotiated_total_price_with_out_tax' => ($item['negotiated_price'] * $item['quantity']),
                        'created_by_id' => Auth::id(),
                        'updated_by_id' => Auth::id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    PurchaseQuotationItem::where('id', $item['id'])->update(['item_status' => 'COMPLETED']);
                    $count += PurchaseQuotationItem::where('id', $item['id'])->count();
                }
            }

           
            if (! empty($items)) {
                PurchaseOrderItem::insert($items);
            }

            $pur = PurchaseQuotationItem::where('purchase_quotation_id', $data['quotation_id'])->count();
            $pq_item['total_amount_without_tax'] = $grand_total_amount_without_tax;
            if ($count === $pur) {
                PurchaseQuotation::where('id', $data['quotation_id'])->update(
                    ['qoutation_status' => 'COMPLETED']
                );
            }

            $purchaseOrder->update($pq_item);

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'purchases/orders');

                $purchaseOrder->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }
            DB::commit();

            return [
                'success' => true,
                'purchaseOrder' => $purchaseOrder,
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
                'purchase_delivery_date' => formatDateYmd($data['purchase_delivery_date']),
                'purchase_quotation_id' => $data['quotation_id'] ?? null,
                'description' => $data['payment_terms'] ?? null,
                'type' => $data['type'] ?? null,
                'total_amount_with_tax' => $data['total_amount'],
                'updated_by_id' => Auth::id(),
                'updated_at' => now(),

            ]);

            if (! empty($data['purchase_order_items'])) {
                $grand_total_amount_without_tax = 0;
                $count_purchase_previous = PurchaseOrder::where('id', '!=', $id)->where('purchase_quotation_id', $data['quotation_id'])->withCount('purchaseOrderItems')->first();
                $count = $count_purchase_previous ? $count_purchase_previous->purchase_order_items_count : 0;

                PurchaseOrderItem::where('purchase_order_id', $id)->delete();
                foreach ($data['purchase_order_items'] as $item) {
                    $grand_total_amount_without_tax += ($item['negotiated_price'] * $item['quantity']) ?? 0;
                    $items[] = [
                        'purchase_order_id' => $id,
                        'purchase_quotation_item_id' => $item['id'],
                        'quantity' => $item['quantity'],
                        'remaining_quantity' => $item['quantity'],
                        'tax_id' => $item['tax_type'],
                        'negotiated_unit_price' => $item['negotiated_price'],
                        'tax_percent' => $item['tax_price'],
                        'unit_tax_amount' => $item['negotiated_unit_price_w_t'] - $item['negotiated_price'],
                        'negotiated_unit_price_with_tax' => $item['negotiated_unit_price_w_t'],
                        'negotiated_total_price_with_tax' => $item['negotiated_total_price_w_t'],
                        'negotiated_total_price_with_out_tax' => ($item['negotiated_price'] * $item['quantity']) ?? null,
                        'created_by_id' => Auth::id(),
                        'updated_by_id' => Auth::id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    PurchaseQuotationItem::where('id', $item['id'])->update(['item_status' => 'COMPLETED']);
                    $count += PurchaseQuotationItem::where('id', $item['id'])->count();
                }
            }

            if (! empty($items)) {
                PurchaseOrderItem::insert($items);
            }
            $pur = PurchaseQuotationItem::where('purchase_quotation_id', $data['quotation_id'])->count();
            $pq_item['total_amount_without_tax'] = $grand_total_amount_without_tax;
            if ($count === $pur) {
                PurchaseQuotation::where('id', $data['quotation_id'])->update(
                    ['qoutation_status' => 'COMPLETED']
                );
            }

            $model->update($pq_item);

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'purchases/orders');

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
                'purchaseOrder' => $model,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);

        $model->purchaseOrderItems()->delete();
        $model->delete();

        return $model;
    }

    public function approve($id)
    {
        $model = $this->model->findOrFail($id);
        try {
            DB::beginTransaction();

            if ($model->status == 'PENDING') {

                // Update Purchase Order Status
                $model->update([
                    'status' => 'APPROVED',
                    'approved_by_id' => Auth::id(),
                    'updated_by_id' => Auth::id(),
                    'approved_date' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            return $model;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getPurchaseOrders()
    {
        return $this->model->where('status', 'APPROVED')
            ->when(request()->boolean('is_remaining_quantity'), function ($query) {
                $query->whereHas('purchaseOrderItems', function ($query) {
                    $query->where('remaining_quantity', '>', 0);
                });
            })
            ->when(request()->boolean('is_remaining_amount'), function ($query) {
                $query->where('paid_amount', '<', DB::raw('total_amount_with_tax'));
            })
            ->with([
                'purchaseOrderItems' => function ($query) {
                    $query->where('remaining_quantity', '>', 0)
                        ->with('purchaseQuotationItem.projectBoqItem.item', 'purchaseQuotationItem.item');
                },
                'purchaseQuotation.project',
            ])->get();
    }
}
