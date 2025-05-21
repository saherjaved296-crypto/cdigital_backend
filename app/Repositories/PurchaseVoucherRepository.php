<?php

namespace App\Repositories;

use App\Models\Tax;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\PurchaseOrder;
use App\Models\ChartOfAccount;
use App\Helpers\ResponseHelper;
use App\Models\PurchaseVoucher;
use App\Models\CustomerAndVendor;
use App\Models\TransactionDetail;
use App\Models\PurchaseVoucherTax;
use Illuminate\Support\Facades\DB;
use App\Models\PurchaseVoucherItem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\PurchaseVoucherRepositoryInterface;

class PurchaseVoucherRepository implements PurchaseVoucherRepositoryInterface
{
    protected $model;

    public function __construct(PurchaseVoucher $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        return $this->model->CompanyFilter()
        ->when($search, function ($query) use ($search) {
            $query->where('code', 'LIKE', "%{$search}%");
        })->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->with(
            [
                'vendor.customerAndVendors',
                'purchaseVoucherItems.account',
                'purchaseVoucherTaxes.tax.companyTaxAccount',
                'createdBy',
                'approvedBy',
                'company'
            ])->findOrFail($id);
    }

    public function create(array $data)
    {

        $current_year = date('y');

            // Generate Voucher Code
            $code = generateVoucherCode('purchase_vouchers', 'code', 11, 'PV-', $current_year);
            

            $vendor = CustomerAndVendor::where('id', $data['vendor_id'])->first();

            $vendorAccount = ChartOfAccount::find($vendor->chart_of_account_id);
            $tax_amount = ($data['total_amount'] * $vendorAccount->rate) / 100;

            
        
        try {
            DB::beginTransaction();

            // Create Purchase Voucher
            $purchaseVoucher = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'purchase_requisition_id' => $data['purchase_requisition_id'],
                'vendor_account_id' => $vendorAccount->id,
                'code' => $code,
                'date' => formatDateYmd($data['date']),
                'bill_invoice_date' => formatDateYmd($data['bill_invoice_date']),
                'bill_invoice_number' => $data['bill_invoice_number'],
                'total_amount' => $data['total_amount'],
                'tax_amount' => $tax_amount,
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];
            if (!empty($data['account_info'])) {
                foreach ($data['account_info'] as $item) {
                    $items[] = [
                        'purchase_voucher_id' => $purchaseVoucher->id,
                        'account_id' => $item['account_id'],
                        'amount'                => $item['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                PurchaseVoucherItem::insert($items);
            }

            // Prepare Purchase Voucher Taxes for Bulk Insert
            $taxes = [];
            if (!empty($data['taxes'])) {
                foreach ($data['taxes'] as $tax) {
                    $taxes[] = [
                        'purchase_voucher_id' => $purchaseVoucher->id,
                        'tax_id' => $tax['tax_id'],
                        'amount'                => $tax['tax_amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                PurchaseVoucherTax::insert($taxes);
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
                    Storage::disk('public')->put("purchases/vouchers/$filename", $decodedData);

                    // Get full URL path for the file
                    $path = request()->getSchemeAndHttpHost() . "/storage/vouchers/orders/$filename";

                    // Save attachment info in the database
                     $purchaseVoucher->attachment()->create([
                        'name' => "purchases/vouchers/$filename",
                        'url' => $path,
                      ]);
                } else {
                    throw new \Exception("Invalid base64 format");
                }
             }

            DB::commit();
            return [
                'success' => true,
                'purchaseVoucher' => $purchaseVoucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $vendor = CustomerAndVendor::where('id', $data['vendor_id'])->first();
        $vendorAccount = ChartOfAccount::find($vendor->chart_of_account_id);
        $tax_amount = ($data['total_amount'] * $vendorAccount->rate) / 100;
        
        try {
            DB::beginTransaction();

            // Update Purchase Voucher
            $purchaseVoucher = $model->update([
                'purchase_requisition_id' => $data['purchase_requisition_id'],
                'vendor_account_id' => $vendorAccount->id,
                'date' => formatDateYmd($data['date']),
                'bill_invoice_date' => formatDateYmd($data['bill_invoice_date']),
                'bill_invoice_number' => $data['bill_invoice_number'],
                'total_amount' => $data['total_amount'],
                'tax_amount' => $tax_amount,
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare Purchase Voucher Items for Bulk Insert
            $items = [];

            if (!empty($data['account_info'])) {

                PurchaseVoucherItem::where('purchase_voucher_id', $id)->delete();

                foreach ($data['account_info'] as $item) {
                    $items[] = [
                        'purchase_voucher_id' => $id,
                        'account_id' => $item['account_id'],
                        'amount'                => $item['amount'],
                        'updated_by_id'           => Auth::id(),
                        'updated_at'       => now(),
                    ];
                }

                PurchaseVoucherItem::insert($items);
            }

            // Prepare Purchase Voucher Taxes for Bulk Insert
            $taxes = [];
            if (!empty($data['taxes'])) {

                PurchaseVoucherTax::where('purchase_voucher_id', $id)->delete();

                foreach ($data['taxes'] as $tax) {
                    $taxes[] = [
                        'purchase_voucher_id' => $id,
                        'tax_id' => $tax['tax_id'],
                        'amount'                => $tax['tax_amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ];
                }

                PurchaseVoucherTax::insert($taxes);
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
                    Storage::disk('public')->put("purchases/vouchers/$filename", $decodedData);

                    // Get full URL path for the file
                    $path = request()->getSchemeAndHttpHost() . "/storage/vouchers/orders/$filename";

                    // Save attachment info in the database
                     $model->attachment()->update([
                        'name' => "purchases/vouchers/$filename",
                        'url' => $path,
                      ]);
                } else {
                    throw new \Exception("Invalid base64 format");
                }
             }

            DB::commit();
            return [
                'success' => true,
                'purchaseVoucher' => $purchaseVoucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function postPurchaseVoucher($id)
    {
        try {

            $purchase_voucher = $this->model->where('id', $id)
            ->with(['vendor','purchaseVoucherItems', 'purchaseVoucherTaxes.tax'])
            ->first();

            DB::beginTransaction();

            if ($purchase_voucher->id == $id && $purchase_voucher->status == 'POSTED') {
                return [
                    'success' => false,
                    'message' => "Purchase Voucher already posted"
                ];
            }

            $total_items_amount = collect($purchase_voucher->purchaseVoucherItems)->sum('amount');
            $total_taxes_amount = collect($purchase_voucher->purchaseVoucherTaxes)->sum('amount');

           

            $total_debit = $total_items_amount + $total_taxes_amount;
            $total_credit = $purchase_voucher->total_amount;
            
            if ($total_debit != $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }
            
            $purchase_voucher->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $purchase_voucher->id,
                'transactionable_type' => PurchaseVoucher::class,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            // vendor transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $purchase_voucher->vendor->id,
                'amount' => $purchase_voucher->total_amount,
                'type' => 'CREDIT',
                'description' => $purchase_voucher->description,
                'reference' => $purchase_voucher->code,
            ]);


            // category transaction
            foreach ($purchase_voucher->purchaseVoucherItems as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $item->account_id,
                    'amount' => $item->amount,
                    'type' => 'DEBIT',
                    'description' => $purchase_voucher->description,
                    'reference' => $purchase_voucher->code,
                ]);
            }


            // taxes transaction
            foreach ($purchase_voucher->purchaseVoucherTaxes as $voucherTax) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $voucherTax->tax->company_tax_account_id,
                    'amount' => $voucherTax->amount,
                    'type' => 'DEBIT',
                    'description' => $purchase_voucher->description,
                    'reference' => $purchase_voucher->code,
                ]);
            }

            
            DB::commit();
            return [
                'success' => true,
                'purchaseVoucher' => $purchase_voucher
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

    public function voucherSubCategories(){
        return  Category::whereNotNull('parent_id')->whereHas('chartOfAccount')->with('chartOfAccount')->get();
    }

    public function getVendorPurchaseVoucherTaxes($id){
        return  $this->model->whereHas('purchaseVoucherTaxes')->get();
    }

    public function getVendorPurchaseVouchers($vendor_account_id){
        return  $this->model->where('vendor_account_id',$vendor_account_id)->where('status','POSTED')
        ->with(['purchaseVoucherItems.account','purchaseVoucherTaxes.tax'])
        ->withSum('debitNotes as total_debit_note_amount','total_amount')
        ->get();
    }
}
