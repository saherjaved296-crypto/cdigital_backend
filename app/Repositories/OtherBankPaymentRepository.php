<?php

namespace App\Repositories;

use App\Models\BankCheque;
use App\Models\Projectable;
use App\Models\Transaction;
use App\Models\OtherBankPayment;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use App\Models\PurchaseRequisition;
use App\Models\OtherBankPaymentItem;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\OtherBankPaymentRepositoryInterface;

class OtherBankPaymentRepository implements OtherBankPaymentRepositoryInterface
{
    protected $model;

    public function __construct(OtherBankPayment $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        // return $this->model->all();
        $status =  request()->get('status', '');
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }
        $otherBankPayment =  $this->model::CompanyFilter()
            ->with('other_bank_payment_items', 'company', 'attachment', 'reason')
            ->latest()
            ->filter(request(['search']))
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()->paginate($row)->appends(request()->query());

        return $otherBankPayment;
    }

    public function find($id)
    {
        $searchCode = request('code');
        $otherBankPayment = $this->model->with('other_bank_payment_items.account', 'other_bank_payment_items.extensionable', 'bank_account', 'createdBy', 'chequable', 'approved_by', 'attachment')
            ->when(is_numeric($id), function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($searchCode, function ($query) use ($searchCode) {
                $query->orWhere('code', $searchCode);
            })
            ->first();

        if (!$otherBankPayment) {
            return [
                'success' => false,
                'message' => 'Other Bank Payment not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $otherBankPayment
        ];
    }

    public function create(array $data)
    {
        // return $data;
        $code_response = generateCode('other_bank_payments', 'OBPV');
        $purchaseRequisition = PurchaseRequisition::find($data['purchase_requisition_id']);
        $projectId = $purchaseRequisition->project_id;

        // return $code_response;
        try {
            DB::beginTransaction();
            // Create Purchase Voucher
            $bankPayment = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'purchase_requisition_id' => $data['purchase_requisition_id'],
                'bank_account_id' => $data['bank_account_id'],
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'date' =>  formatDateYmd($data['date']),
                'cheque_number' => $data['cheque_number'],
                'total_amount' => $data['amount'],
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            if (!empty($projectId)) {
                $bankPayment->projectable()->create([
                    'company_id' => Auth::user()->company_id,
                    'project_id' => $projectId,
                    'projectable_id' => $bankPayment->id,
                    'projectable_type' => OtherBankPayment::class,
                    'amount' => $bankPayment->total_amount,
                    'type' => 'DEBIT',
                    'date' => formatDateYmd($data['date']),
                    'created_by_id'    => Auth::id(),
                    'updated_by_id'    => Auth::id(),
                ]);
            }


            $bankPayment->chequable()->create([
                'company_id' => Auth::user()->company_id,
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'cheque_amount' => $data['amount'],
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'type' => 'CREDIT',
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'payments/other-bank-payments');

                $bankPayment->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            // Prepare Purchase Voucher Items for Bulk Insert
            if (!empty($data['other_accounts'])) {
                foreach ($data['other_accounts'] as $account) {
                    $otherBankPaymentItem = OtherBankPaymentItem::create([
                        'other_bank_payment_id' =>  $bankPayment->id,
                        'account_id' => $account['account_id'],
                        'amount'                => $account['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ]);

                    if (!empty($account['extensions'])) {
                        foreach ($account['extensions'] as $extension) {
                            $otherBankPaymentItem->extensionable()->create([
                                'company_id' => Auth::user()->company_id,
                                'extension_id' => $extension['extension_id'],
                                'project_id' => $projectId ?? null,
                                'project_site_id' => $extension['project_site_id'] ?? null,
                                'amount' => $extension['amount'],
                                'km_quantity' => $extension['km_quantity'],
                                'description' => $extension['description'],
                                'date' => formatDateYmd($extension['date']),
                                'created_by_id'    => Auth::id(),
                                'updated_by_id'    => Auth::id(),
                            ]);
                        }
                    }
                }
            }

            DB::commit();
            return [
                'success' => true,
                'OtherBankPayment' => $bankPayment
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $purchaseRequisition = PurchaseRequisition::find($data['purchase_requisition_id']);
        $projectId = $purchaseRequisition->project_id;

        if (!$model) {
            return [
                'success' => false,
                'message' => "Other Bank Payment not found"
            ];
        }
        if($model->status == 'POSTED') {
            return [
                'success' => false,
                'message' => "Other Bank Payment already posted"
            ];
        }
        try {
            DB::beginTransaction();
            $model->update([
                'bank_account_id' => $data['bank_account_id'],
                'purchase_requisition_id' => $data['purchase_requisition_id'],
                'cheque_number' => $data['cheque_number'],
                'date' =>  formatDateYmd($data['date']),
                'total_amount' => $data['amount'],
                'description'          => $data['description'],
                'updated_by_id'    => Auth::id(),
            ]);

            if (!empty($projectId)) {
                $model->projectable()->updateOrCreate([
                    'company_id' => Auth::user()->company_id,
                    'project_id' => $projectId,
                    'amount' => $data['amount'],
                    'date' => formatDateYmd($data['date']),
                    'updated_by_id'    => Auth::id(),
                ]);
            }

            $model->chequable()->update([
                'bank_account_id' => $data['bank_account_id'],
                'cheque_number' => $data['cheque_number'],
                'cheque_amount' => $data['amount'],
                'type' => 'CREDIT',
                // 'presenting_date' => formatDateYmd($data['presenting_date']),
                'updated_by_id' => Auth::id(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'payments/other-bank-payments');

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

            // Prepare Purchase Voucher Items for Bulk Insert
            if (!empty($data['other_accounts'])) {
                $items = OtherBankPaymentItem::where('other_bank_payment_id', $id)->get();

                foreach ($items as $item) {
                    $item->extensionable()->forceDelete();
                    $item->forceDelete();
                }

                foreach ($data['other_accounts'] as $account) {
                    $otherBankPaymentItem = OtherBankPaymentItem::create([
                        'other_bank_payment_id' =>  $id,
                        'account_id' => $account['account_id'],
                        'amount'                => $account['amount'],
                        'created_by_id'           => Auth::id(),
                        'updated_by_id'           => Auth::id(),
                    ]);

                    if (!empty($account['extensions'])) {
                        foreach ($account['extensions'] as $extension) {
                            $otherBankPaymentItem->extensionable()->create([
                                'company_id' => Auth::user()->company_id,
                                'extension_id' => $extension['extension_id'],
                                'project_id' => $projectId ?? null,
                                'project_site_id' => $extension['project_site_id'] ?? null,
                                'amount' => $extension['amount'],
                                'km_quantity' => $extension['km_quantity'],
                                'description' => $extension['description'],
                                'date' => formatDateYmd($extension['date']),
                                'created_by_id'    => Auth::id(),
                                'updated_by_id'    => Auth::id(),
                            ]);
                        }
                    }
                }
            }

            DB::commit();
            return [
                'success' => true,
                'data' => $model
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    public function updateOtherBankPaymentStatus($id, $status)
    {
        try {
            $bankPayment = $this->model->where('id', $id)
                ->with(['bank_account', 'other_bank_payment_items'])
                ->first();
            if ($bankPayment->id == $id && $bankPayment->status == 'APPROVED') {
                return [
                    'success' => false,
                    'message' => "Other Bank Payment already approved"
                ];
            }

            $total_debit = collect($bankPayment->other_bank_payment_items)->sum('amount');
            $total_credit = $bankPayment->total_amount;


            if ($total_debit != $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
                ];
            }

            DB::beginTransaction();

            $bankPayment->update([
                'status'       => 'POSTED',
                'approved_by_id' => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $bankPayment->id,
                'transactionable_type' => OtherBankPayment::class,
                'date' => $bankPayment->date,
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
            ]);

            // vendor transaction
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'chart_of_account_id' => $bankPayment->bank_account->id,
                'amount' => $bankPayment->total_amount,
                'type' => 'CREDIT',
                'description' => $bankPayment->description,
                'reference' => $bankPayment->code,
            ]);
            // category transaction
            foreach ($bankPayment->other_bank_payment_items as $otherBankPaymentItem) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $otherBankPaymentItem->account->id,
                    'amount' => $otherBankPaymentItem->amount,
                    'type' => 'DEBIT',
                    'description' => $bankPayment->description,
                    'reference' => $bankPayment->code,
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return $bankPayment;
    }
    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }

    public function getOtherBankPayments()
    {
        $otherPayments = $this->model->CompanyFilter()->where('status', 'POSTED')->get();
        if (!$otherPayments) {
            return [
                'success' => false,
                'message' => 'Other Payments not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $otherPayments,
        ];
    }
}
