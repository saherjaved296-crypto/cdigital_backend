<?php

namespace App\Repositories;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\VendorDebitNote;
use App\Models\VendorDebitNoteItem;
use App\Repositories\Interfaces\VendorDebitNoteRepositoryInterface;
use App\Services\Base64FileUploader;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VendorDebitNoteRepository implements VendorDebitNoteRepositoryInterface
{
    protected $model;

    public function __construct(VendorDebitNote $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        $status = request()->get('status', '');

        return $this->model->CompanyFilter()
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'LIKE', "%{$search}%");
            })->with('attachment', 'reason')->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        $searchCode = request('code');
        $vendorDebitNote = $this->model->with([
            'vendorDebitNoteItems.account',
            'vendorDebitNoteItems.purchaseVoucherItem',
            'vendorAccount',
            'attachment',
            'createdBy',
            'approvedBy',
        ])
            ->when(is_numeric($id), function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($searchCode, function ($query) use ($searchCode) {
                $query->orWhere('code', $searchCode);
            })
            ->first();

        if (! $vendorDebitNote) {
            return [
                'success' => false,
                'message' => 'Vendor Debit Note not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $vendorDebitNote,
        ];

    }

    public function create(array $data)
    {
        $code_response = generateCode('vendor_debit_notes', 'VDN');
        try {
            DB::beginTransaction();

            // Create Vendor Debit Note
            $vendorDebitNote = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'vendor_account_id' => $data['vendor_account_id'],
                'purchase_voucher_id' => $data['purchase_voucher_id'],
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'date' => formatDateYmd($data['date']),
                'total_amount' => $data['current_dn_amount'],
                'description' => $data['description'],
                'created_by_id' => Auth::id(),
                'created_at' => now(),
            ]);

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'payments/vendor-debit-notes');

                $vendorDebitNote->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            // Prepare Vendor Debit Note Items for Bulk Insert
            $items = [];
            if (! empty($data['vendor_debit_note_items'])) {
                foreach ($data['vendor_debit_note_items'] as $item) {
                    $items[] = [
                        'vendor_debit_note_id' => $vendorDebitNote->id,
                        'purchase_voucher_item_id' => $item['purchase_voucher_item_id'],
                        'chart_of_account_id' => $item['account_id'],
                        'amount' => $item['adjust_amount'],
                        'created_by_id' => Auth::id(),
                        'updated_by_id' => Auth::id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                VendorDebitNoteItem::insert($items);
            }

            DB::commit();

            return [
                'success' => true,
                'vendorDebitNote' => $vendorDebitNote,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        if (! $model) {
            return response()->json([
                'success' => false,
                'message' => 'Vendor Debit Note not found.',
            ], 404); // Return 404 status
        }
        if ($model->status == 'POSTED') {
            return response()->json([
                'success' => false,
                'message' => 'Vendor Debit Note already POSTED, cannot be updated.',
            ], 422); // Return 422 (Unprocessable Entity) or 400 (Bad Request)
        }

        // return $data;
        try {
            DB::beginTransaction();

            $model->update([
                'date' => formatDateYmd($data['date']),
                'total_amount' => $data['current_dn_amount'],
                'description' => $data['description'],
                'updated_by_id' => Auth::id(),
                // 'created_at'       => now(),
                'updated_at' => now(),
            ]);
            $vendorDebitNote = $model->fresh(); // get updated model

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'payments/vendor-debit-notes');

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

            // Prepare Vendor Debit Note Items for Bulk Insert
            $items = [];

            if (! empty($data['vendor_debit_note_items'])) {

                VendorDebitNoteItem::where('vendor_debit_note_id', $id)->delete();

                foreach ($data['vendor_debit_note_items'] as $item) {
                    $items[] = [
                        'vendor_debit_note_id' => $id,
                        'purchase_voucher_item_id' => $item['purchase_voucher_item_id'],
                        'chart_of_account_id' => $item['account_id'],
                        'amount' => $item['adjust_amount'],
                        'created_by_id' => Auth::id(),
                        'updated_by_id' => Auth::id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                VendorDebitNoteItem::insert($items);
            }

            DB::commit();

            return [
                'success' => true,
                'vendorDebitNote' => $vendorDebitNote,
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

    public function postVendorDebitNote($id)
    {
        try {

            $vendorDebitNote = $this->model->where('id', $id)
                ->with(['vendorDebitNoteItems', 'purchaseVoucher'])
                ->first();

            DB::beginTransaction();

            $total_debit = round($vendorDebitNote->total_amount, 2);
            $total_credit = round(collect($vendorDebitNote->vendorDebitNoteItems)->sum('amount'), 2);

            if ($total_debit !== $total_credit) {
                return [
                    'success' => false,
                    'message' => 'Debit amount and Credit amount must be equal.',
                ];
            }

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $vendorDebitNote->id,
                'transactionable_type' => VendorDebitNote::class,
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            // vendor transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $vendorDebitNote->vendor_account_id,
                'amount' => $vendorDebitNote->total_amount,
                'type' => 'DEBIT',
                'description' => $vendorDebitNote->description,
                'reference' => $vendorDebitNote->code,
            ]);

            // category transaction
            foreach ($vendorDebitNote->vendorDebitNoteItems as $vendorDebitNoteItem) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $vendorDebitNoteItem->chart_of_account_id,
                    'amount' => $vendorDebitNoteItem->amount,
                    'type' => 'CREDIT',
                    'description' => $vendorDebitNote->description,
                    'reference' => $vendorDebitNote->code,
                ]);
            }

            // Update paid_debit_note_amount field on purchase voucher instance
            $previous_paid_debit_note_amount = $vendorDebitNote->purchaseVoucher->paid_debit_note_amount;
            $vendorDebitNote->purchaseVoucher->update([
                'paid_debit_note_amount' => round($previous_paid_debit_note_amount + $total_debit, 2),
            ]);

            $vendorDebitNote->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'approval_date' => now(),
            ]);

            DB::commit();

            return [
                'success' => true,
                'vendorDebitNote' => $vendorDebitNote,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function unpostVendorDebitNote($id)
    {
        try {
            $vendorDebitNote = $this->model->where('id', $id)
                ->with(['vendorDebitNoteItems', 'purchaseVoucher'])
                ->first();
            if ($vendorDebitNote->status !== 'POSTED') {
                throw new Exception('Invalid Debit Note status for Unposting');
            }

            DB::beginTransaction();

            $vendorDebitNote->transaction?->delete();

            $total_debit_note_amount = $vendorDebitNote->total_amount;

            // Update paid_debit_note_amount field on purchase voucher instance
            $previous_paid_debit_note_amount = $vendorDebitNote->purchaseVoucher->paid_debit_note_amount;

            // To avoid negative value for previosally posted note
            if (round($previous_paid_debit_note_amount - $total_debit_note_amount, 2) >= 0) {
                $vendorDebitNote->purchaseVoucher->update([
                    'paid_debit_note_amount' => round($previous_paid_debit_note_amount - $total_debit_note_amount, 2),
                ]);
            }

            $vendorDebitNote->update([
                'status' => 'PENDING',
                'updated_by_id' => Auth::id(),
                'approved_by_id' => null,
                'approval_date' => null,
            ]);

            DB::commit();

            return [
                'success' => true,
                'vendorDebitNote' => $vendorDebitNote,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getVendorDebitNotes()
    {
        return $this->model->when(request()->has('vendor_account_id'), function ($query) {
            return $query->where('vendor_account_id', request()->input('vendor_account_id'))
                ->where('is_adjusted', 0);
        })->get();
    }
}
