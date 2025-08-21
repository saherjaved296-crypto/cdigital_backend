<?php

namespace App\Repositories;

use App\Models\PurchaseQuotation;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\PurchaseQuotationItem;
use App\Repositories\Interfaces\PurchaseQuotationRepositoryInterface;
class PurchaseQuotationRepository implements PurchaseQuotationRepositoryInterface
{
    protected $model;

    public function __construct(PurchaseQuotation $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage='10', $search = '')
    {
            $qoutation_status = request()->get('qoutation_status', '');
            $status =  request()->get('status', '');

            return $this->model
                ->CompanyFilter()
                ->when($search, function ($query) use ($search) {
                    $query->where('payment_terms', 'LIKE', "%{$search}%");
                })
                ->when($qoutation_status, function ($query) use ($qoutation_status) {
                    $query->where('qoutation_status', $qoutation_status);
                })
                 ->when($status, function ($query) use ($status) {
                    $query->where('status', $status);
                })
                ->with(['project', 'vendor', 'attachment', 'reason'])
              ->latest()
                ->paginate($itemsPerPage);
    }

    public function find($id)
    {
        $searchPqNo = request('search_pq_no');
        $purchaseQuotation = $this->model
        ->with([
            'purchaseQuotationItems.ProjectBoqItem.item',
            'purchaseQuotationItems.item',
            'boqsQuotationItems.ProjectBoqItem.item', 
            'nonBoqsQuotationItems.item', 
            'attachment'
        ])
        ->when(is_numeric($id), function ($query) use ($id) {
            $query->where('id', $id);
        })
        ->when($searchPqNo, function ($query) use ($searchPqNo) {
            $query->orWhere('pq_no', $searchPqNo);
        })
        ->first();

        if(!$purchaseQuotation){
            return [
            'success' => false,
            'message' => 'Purchase Qoutation not found.'
            ];
        }
        return [
                'success' => true,
                'data' => $purchaseQuotation
        ];
        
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
            $items = [];

            if (!empty($data['items'])) {
                foreach ($data['items'] as $item) {
                    if(!isset($item['item_id']) || empty($item['item_id'])) {
                        continue; 
                    }
                    $items[] = [
                        'purchase_quotation_id' => $purchaseQuotation->id,
                        'item_id' => $item['item_id'] ,
                        'quotation_price'       => $item['quotation_unit_price'],
                        'created_by_id'         => Auth::id(),
                        'updated_by_id'         => Auth::id(),
                        'created_at'            => now(),
                        'updated_at'            => now(),
                    ];
                }
                PurchaseQuotationItem::insert($items);
            }
            

            
            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'purchases/quotations');

               $purchaseQuotation->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }


           
            DB::commit();

            if(!$purchaseQuotation){
                return [
                'success' => false,
                'message' => 'Purchase Qoutation creation error.'
                ];
            }
            return [
                    'success' => true,
                    'data' => $purchaseQuotation
            ];
            // return $purchaseQuotation;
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

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'purchases/quotations');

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

            // Prepare Purchase Quotation Items for Bulk Insert
            $items = [];

            if (!empty($data['purchase_quotation_items'])) {

                // Delete old items against this purchase requisition if new items are present
                PurchaseQuotationItem::where('purchase_quotation_id', $id)->whereNull('item_id')->delete();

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
                // Bulk Insert Purchase Quotation Items
                if (!empty($items)) {
                    PurchaseQuotationItem::insert($items);
                }
            }

            $items = [];

            if (!empty($data['items'])) {
                PurchaseQuotationItem::where('purchase_quotation_id', $id)->whereNull('project_boq_item_id')->delete();
                foreach ($data['items'] as $item) {
                    if(!isset($item['item_id']) || empty($item['item_id'])) {
                        continue; 
                    }
                    $items[] = [
                        'purchase_quotation_id' => $id,
                        'item_id' => $item['item_id'] ,
                        'quotation_price'       => $item['quotation_unit_price'],
                        'created_by_id'         => Auth::id(),
                        'updated_by_id'         => Auth::id(),
                        'created_at'            => now(),
                        'updated_at'            => now(),
                    ];
                }
                PurchaseQuotationItem::insert($items);
            }

            
            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'purchases/quotations');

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

    public function getPurchaseQuotations()
    {
        return $this->model->where('status', 'APPROVED')
            ->when(request()->boolean('is_item_pending'), function ($query) {
                return $query->whereHas('purchaseQuotationItems', function ($subQuery) {
                    $subQuery->where('item_status', 'PENDING');
                });
            })
            ->with('vendor')
            ->get();
    }

}
