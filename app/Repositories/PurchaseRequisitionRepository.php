<?php

namespace App\Repositories;

use App\Models\PurchaseOrderItem;
use Illuminate\Support\Facades\DB;
use App\Models\PurchaseRequisition;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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
        'purchaseRequisitionItems.purchaseOrderItem.purchaseQuotationItem.ProjectBoqItem.item',
        'project',
        'purchaseRequisitionItems.tax',
        'purchaseOrder.purchaseOrderItems.purchaseQuotationItem.ProjectBoqItem.item',
        'purchaseOrder.purchaseOrderItems.tax', 
        'vendor', 
        'createdBy', 
        'approvedBy'
        )->findOrFail($id);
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
                $data = request()->attachment;

                // Match any data URI with base64 content
                if (preg_match('/^data:(.*);base64,/', $data, $matches)) {
                    $mime = $matches[1]; // Extract MIME type
                    $base64Data = substr($data, strpos($data, ',') + 1); // Remove "data:*;base64," part
                    $decodedData = base64_decode($base64Data);

                    // If decoding failed
                    if ($decodedData === false) {
                        throw new \Exception("Base64 decode failed");
                    }

                    // Map MIME types to file extensions
                    $mimeToExtension = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'application/pdf' => 'pdf',
                        'application/msword' => 'doc',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
                    ];

                    // Check if MIME type is valid
                    if (!array_key_exists($mime, $mimeToExtension)) {
                        throw new \Exception("Unsupported file type: " . $mime);
                    }

                    // Get file extension from MIME type
                    $extension = $mimeToExtension[$mime];
                    $filename = uniqid() . '.' . $extension;

                    // Store the file in the 'public' disk (storage/app/public)
                    Storage::disk('public')->put("purchases/requisitions/$filename", $decodedData);

                    // Get full URL path for the file
                    $path = request()->getSchemeAndHttpHost() . "/storage/requisitions/orders/$filename";

                    // Save attachment info in the database
                      $purchaseRequisition->attachment()->create([
                        'name' => "purchases/requisitions/$filename",
                        'url' => $path,
                    ]);
                } else {
                    throw new \Exception("Invalid base64 format");
                }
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
        $purchaseRequisition = $this->model->findOrFail($id);

        try {
            DB::beginTransaction();

            // Update Purchase Requisition
            $purchaseRequisition->update([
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

            // Prepare Purchase Requisition Items for Bulk Insert
            $items = [];

            if (!empty($data['purchase_requisition_items'])) {

                PurchaseRequisitionItem::where('purchase_requisition_id', $id)->delete();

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

            // if (!empty(request()->attachment)) {
            //     $data = request()->attachment;

            //     // Match any data URI with base64 content
            //     if (preg_match('/^data:(.*);base64,/', $data, $matches)) {
            //         $mime = $matches[1]; // Extract MIME type
            //         $base64Data = substr($data, strpos($data, ',') + 1); // Remove "data:*;base64," part
            //         $decodedData = base64_decode($base64Data);

            //         // If decoding failed
            //         if ($decodedData === false) {
            //             throw new \Exception("Base64 decode failed");
            //         }

            //         // Map MIME types to file extensions
            //         $mimeToExtension = [
            //             'image/jpeg' => 'jpg',
            //             'image/png' => 'png',
            //             'application/pdf' => 'pdf',
            //             'application/msword' => 'doc',
            //             'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            //         ];

            //         // Check if MIME type is valid
            //         if (!array_key_exists($mime, $mimeToExtension)) {
            //             throw new \Exception("Unsupported file type: " . $mime);
            //         }

            //         // Get file extension from MIME type
            //         $extension = $mimeToExtension[$mime];
            //         $filename = uniqid() . '.' . $extension;

            //         // Store the file in the 'public' disk (storage/app/public)
            //         Storage::disk('public')->put("purchases/requisitions/$filename", $decodedData);

            //         // Get full URL path for the file
            //         $path = request()->getSchemeAndHttpHost() . "/storage/requisitions/orders/$filename";

            //         // Save attachment info in the database
            //           $model->attachment()->update([
            //             'name' => "purchases/requisitions/$filename",
            //             'url' => $path,
            //         ]);
            //     } else {
            //         throw new \Exception("Invalid base64 format");
            //     }
            // }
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
                if(request()->has('dont_have_obpv'))
                    $query->whereDoesntHave('otherBankPaymentVoucher')->whereNull('vendor_id');
            })
            ->when(request()->has('requisition_id'), function ($query) {
                    $query->orWhere('id', request()->string('requisition_id'));
            })
            ->where('status', 'APPROVED')
            ->get();
    }
}
