<?php

namespace App\Repositories;

use App\Models\PurchaseQuotation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\PurchaseQuotationItem;
use App\Repositories\Interfaces\PurchaseQuotationRepositoryInterface;

class PurchaseQuotationRepository implements PurchaseQuotationRepositoryInterface
{
    protected $model;

    public function __construct(PurchaseQuotation $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        $status = '';
        if(request()->has('qoutation_status')){
            $status = request()->get('qoutation_status');
        }   
        return $this->model
        ->when($search, function ($query) use ($search) {
            $query->where('payment_terms', 'LIKE', "%{$search}%");
        })->when($status, function ($query) use ($status) {
            $query->where('qoutation_status', $status);
        })
        ->with(['project','vendor'])->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->with(['purchaseQuotationItems.ProjectBoqItem.item'])->findOrFail($id);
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
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return $model;
    }


    public function create(array $data)
    {
        $current_year = date('y');
        $code = generateVoucherCode('purchase_quotations', 'pq_no', 11, 'PQ-', $current_year);

        try {
            DB::beginTransaction();

            // Create Purchase Quotation
            $purchaseQuotation = $this->model->create([
                'company_id'       => Auth::user()->company_id,
                'pq_no'            => $code,
                'project_id'   => $data['project_id'],
                'vendor_id'        => $data['vendor_id'],
                'quotation_date'   => formatDateYmd($data['quotation_date']),
                'delivery_date'    => formatDateYmd($data['delivery_date']),
                'payment_terms'    => $data['payment_terms'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            // Prepare Purchase Quotation Items for Bulk Insert
            $items = [];

            if (!empty($data['purchase_quotation_items'])) {
                foreach ($data['purchase_quotation_items'] as $item) {
                    $items[] = [
                        'purchase_quotation_id' => $purchaseQuotation->id,
                        'project_boq_item_id' => $item['item_id'] ,
                        'quotation_price'       => $item['quotation_price'],
                        'created_by_id'         => Auth::id(),
                        'updated_by_id'         => Auth::id(),
                        'created_at'            => now(),
                        'updated_at'            => now(),
                    ];
                }
                PurchaseQuotationItem::insert($items);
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
                    Storage::disk('public')->put("purchases/quotations/$filename", $decodedData);

                    // Get full URL path for the file
                    $path = request()->getSchemeAndHttpHost() . "/storage/purchases/quotations/$filename";

                    // Save attachment info in the database
                    $purchaseQuotation->attachment()->create([
                        'name' => "purchases/quotations/$filename",
                        'url' => $path,
                    ]);
                } else {
                    throw new \Exception("Invalid base64 format");
                }
            }


            DB::commit();
            return $purchaseQuotation;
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

            // Update Purchase Quotation
            $model->update([
                'company_id'       => Auth::user()->company_id,
                'project_id'   => $data['project_id'],
                'vendor_id'        => $data['vendor_id'],
                'quotation_date'   => formatDateYmd($data['quotation_date']),
                'delivery_date'    => formatDateYmd($data['delivery_date']),
                'payment_terms'    => $data['payment_terms'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Quotation Items for Bulk Insert
            $items = [];

            if (!empty($data['purchase_quotation_items'])) {

                // Delete old items against this purchase requisition if new items are present
                PurchaseQuotationItem::where('purchase_quotation_id', $id)->delete();

                foreach ($data['purchase_quotation_items'] as $item) {
                    $items[] = [
                        'purchase_quotation_id' => $id,
                        'project_boq_item_id' => $item['item_id'] ?? null,
                        'quotation_price'       => $item['quotation_price'] ?? null,
                        'created_by_id'         => Auth::id(),
                        'updated_by_id'         => Auth::id(),
                        'created_at'            => now(),
                        'updated_at'            => now(),
                    ];
                }
            }

            // Bulk Insert Purchase Quotation Items
            if (!empty($items)) {
                PurchaseQuotationItem::insert($items);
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
                    Storage::disk('public')->put("purchases/quotations/$filename", $decodedData);

                    // Get full URL path for the file
                    $path = request()->getSchemeAndHttpHost() . "/storage/purchases/quotations/$filename";

                    // Save attachment info in the database
                    $model->attachment()->update([
                        'name' => "purchases/quotations/$filename",
                        'url' => $path,
                    ]);
                } else {
                    throw new \Exception("Invalid base64 format");
                }
            }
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

        $model->purchaseQuotationItems()->delete();
        $model->delete();
        return $model;
    }

    
    public function getPurchaseQuotation($id)
    {
        return $this->model
        ->whereHas('purchaseQuotationItems', function ($query) {
            $query->where('item_status', 'PENDING');
        })
        ->with(['purchaseQuotationItems' => function ($query) {
            $query->where('item_status', 'PENDING')
                ->with(['ProjectBoqItem.item']);
        }])
        ->findOrFail($id);
    }
}
