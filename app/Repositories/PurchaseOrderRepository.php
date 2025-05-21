<?php

namespace App\Repositories;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseQuotation;
use App\Models\PurchaseQuotationItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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
        })->with('purchaseQuotation.vendor')->paginate($itemsPerPage);
    }

    public function find($id)
    {
        // dd($id);
        return $this->model->with('purchaseOrderItems.purchaseQuotationItem.ProjectBoqItem.item','purchaseOrderItems.tax')->findOrFail($id);
    }


    public function create(array $data)
    {
       

        $current_year = date('y');
        $code = generateVoucherCode('purchase_orders', 'po_number', 11, 'PO-', $current_year);

        DB::beginTransaction();
        
        try {

            // Create Purchase Order
            $purchaseOrder = $this->model->create([
                'company_id'       => Auth::user()->company_id,
                'po_number'            => $code ?? null,
                'purchase_order_date' => formatDateYmd($data['purchase_order_date']),
                'purchase_delivery_date' => formatDateYmd($data['purchase_delivery_date']),
                'purchase_quotation_id' => $data['quotation_id'] ?? null,
                'status'       => $data['status'] ?? null,
                'description'          => $data['payment_terms'] ?? null,
                'total_amount_with_tax' => $data['total_amount'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Order Items for Bulk Insert
            $items = [];

            if (!empty($data['purchase_order_items'])) {
                $grand_total_amount_without_tax = 0;
                $count_purchase_previous = PurchaseOrder::where('purchase_quotation_id',$data['quotation_id'])->withCount('purchaseOrderItems')->first();
                $count = $count_purchase_previous ? $count_purchase_previous->purchase_order_items_count : 0;
                foreach ($data['purchase_order_items'] as $item) {
                    $grand_total_amount_without_tax += ($item['negotiated_price'] * $item['quantity']) ?? 0;
                    $items[] = [
                        'purchase_order_id' => $purchaseOrder->id,
                        'purchase_quotation_item_id' => $item['id'],
                        'quantity'                => $item['quantity'],
                        'remaining_quantity'                => $item['quantity'],
                        'tax_id'=> $item['tax_type'],
                        'negotiated_unit_price'=> $item['negotiated_price'],
                        'tax_percent'=> $item['tax_price'],
                        'unit_tax_amount'=> $item['negotiated_unit_price_w_t'] - $item['negotiated_price'],
                        'negotiated_unit_price_with_tax'=> $item['negotiated_unit_price_w_t'],
                        'negotiated_total_price_with_tax'=> $item['negotiated_total_price_w_t'],
                        'negotiated_total_price_with_out_tax'=> ($item['negotiated_price'] * $item['quantity']),
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                        'created_at'              => now(),
                        'updated_at'              => now(),
                    ];
                    PurchaseQuotationItem::where('id',$item['id'])->update(['item_status'=>'COMPLETED']);
                    $count += PurchaseQuotationItem::where('id',$item['id'])->count();
                }
            }

            // Bulk Insert Purchase Order Items
            if (!empty($items)) {
                PurchaseOrderItem::insert($items);
            }

            
            $pur = PurchaseQuotationItem::where('purchase_quotation_id',$data['quotation_id'])->count();
            $pq_item['total_amount_without_tax'] = $grand_total_amount_without_tax;
            if($count === $pur){
                PurchaseQuotation::where('id',$data['quotation_id'])->update(
                    ['qoutation_status'=>'COMPLETED']
                );
            }

            $purchaseOrder->update($pq_item);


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
                    Storage::disk('public')->put("purchases/orders/$filename", $decodedData);

                    // Get full URL path for the file
                    $path = request()->getSchemeAndHttpHost() . "/storage/purchases/orders/$filename";

                    // Save attachment info in the database
                     $purchaseOrder->attachment()->create([
                        'name' => "purchases/orders/$filename",
                        'url' => $path,
                    ]);
                } else {
                    throw new \Exception("Invalid base64 format");
                }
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
                'purchase_delivery_date' => formatDateYmd($data['purchase_delivery_date']),
                'purchase_quotation_id' => $data['quotation_id'] ?? null,
                'description'          => $data['payment_terms'] ?? null,
                'total_amount_with_tax' => $data['total_amount'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
                
            ]);

            if (!empty($data['purchase_order_items'])) {
                $grand_total_amount_without_tax = 0;
                $count_purchase_previous = PurchaseOrder::where('id','!=',$id)->where('purchase_quotation_id',$data['quotation_id'])->withCount('purchaseOrderItems')->first();
                $count = $count_purchase_previous ? $count_purchase_previous->purchase_order_items_count : 0;
                
                PurchaseOrderItem::where('purchase_order_id',$id)->delete();
                foreach ($data['purchase_order_items'] as $item) {
                    $grand_total_amount_without_tax += ($item['negotiated_price'] * $item['quantity']) ?? 0;
                    $items[] = [
                        'purchase_order_id' => $id,
                        'purchase_quotation_item_id' => $item['id'],
                        'quantity'                => $item['quantity'],
                        'remaining_quantity'                => $item['quantity'],
                        'tax_id'=> $item['tax_type'],
                        'negotiated_unit_price'=> $item['negotiated_price'],
                        'tax_percent'=> $item['tax_price'],
                        'unit_tax_amount'=> $item['negotiated_unit_price_w_t'] - $item['negotiated_price'],
                        'negotiated_unit_price_with_tax'=> $item['negotiated_unit_price_w_t'],
                        'negotiated_total_price_with_tax'=> $item['negotiated_total_price_w_t'],
                        'negotiated_total_price_with_out_tax'=> ($item['negotiated_price'] * $item['quantity']) ?? null,
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                        'created_at'              => now(),
                        'updated_at'              => now(),
                    ];
                    PurchaseQuotationItem::where('id',$item['id'])->update(['item_status'=>'COMPLETED']);
                    $count += PurchaseQuotationItem::where('id',$item['id'])->count();
                }
            }

            if (!empty($items)) {
                PurchaseOrderItem::insert($items);
            }
            $pur = PurchaseQuotationItem::where('purchase_quotation_id',$data['quotation_id'])->count();
            $pq_item['total_amount_without_tax'] = $grand_total_amount_without_tax;
            if($count === $pur){
                PurchaseQuotation::where('id',$data['quotation_id'])->update(
                    ['qoutation_status'=>'COMPLETED']
                );
            }

            $model->update($pq_item);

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
                    Storage::disk('public')->put("purchases/orders/$filename", $decodedData);

                    // Get full URL path for the file
                    $path = request()->getSchemeAndHttpHost() . "/storage/purchases/orders/$filename";

                    // Save attachment info in the database
                     $model->attachment()->update([
                        'name' => "purchases/orders/$filename",
                        'url' => $path,
                    ]);
                } else {
                    throw new \Exception("Invalid base64 format");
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
            with(['purchaseOrderItems.purchaseQuotationItem.ProjectBoqItem.item',
                'purchaseQuotation.vendor','purchaseOrderItems.tax'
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

    public function getPurchaseOrders()
    {
        return $this->model->whereHas('purchaseOrderItems', function($query){
            $query->where('remaining_quantity', '>', 0);
        })
        ->with([
            'purchaseOrderItems' => function ($query) {
                $query->where('remaining_quantity', '>', 0)
                    ->with('purchaseQuotationItem.projectBoqItem.item');
            },
            'purchaseQuotation.project',
        ])->get();
    }

}

