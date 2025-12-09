<?php

namespace App\Repositories;

use App\Models\JournalVoucher;
use App\Models\JournalVoucherItem;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Repositories\Interfaces\JournalVoucherRepositoryInterface;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class JournalVoucherRepository implements JournalVoucherRepositoryInterface
{
    protected $model;

    public function __construct(JournalVoucher $model)
    {
        $this->model = $model;
    }

    public function all($type, $itemsPerPage, $search)
    {
        $status = request()->get('status', '');

        return $this->model
            ->CompanyFilter()
            ->where('type', $type)
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'LIKE', "%{$search}%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->with('attachment', 'reason')->latest()->paginate($itemsPerPage);
    }

    public function find($type, $id)
    {
        $searchCode = request('code');
        $journalVoucher = $this->model->where('type', $type)->with(
            [
                'journalVoucherItems.chartOfAccount',
                'attachment',
                'createdBy',
                'approvedBy',
            ]
        )
            ->when(is_numeric($id), function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($searchCode, function ($query) use ($searchCode) {
                $query->where('code', $searchCode);
            })
            ->first();

        if ($journalVoucher) {

            $groupedVoucherItems = [];

            $groupedItemsByType = $journalVoucher->journalVoucherItems->groupBy('type');    // CREDIT or DEBIT
            $id = 0;
            foreach ($groupedItemsByType as $type => $items) {
                $grouped = $items
                    ->groupBy(function ($item) {
                        return optional($item->chartOfAccount->parent)->name;
                    })
                    ->map(function ($itemsGroupedByParent, $parentName) use (&$id) {
                        return [
                            'id' => $id++,  // Required for Row Expansion
                            'account_name' => $parentName,
                            'account_number' => $itemsGroupedByParent->first()->chartOfAccount?->parent?->account_number,
                            'amount' => $itemsGroupedByParent->sum('amount'),
                            'items' => $itemsGroupedByParent,
                        ];
                    })
                    ->values();

                $groupedVoucherItems[$type] = $grouped;
            }
            $journalVoucher->groupedVoucherItems = $groupedVoucherItems;
        }

        if (! $journalVoucher) {
            return [
                'success' => false,
                'message' => 'Journal Voucher not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $journalVoucher,
        ];
    }

    public function create($type, array $data)
    {
        $code_response = generateCode('journal_vouchers', 'JV');

        try {
            DB::beginTransaction();

            $JournalVoucher = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'code' => $code_response['code'],
                'number' => $code_response['number'],
                'date' => formatDateYmd($data['date']),
                'refrence_number' => $data['refrence_number'],
                'type' => $data['type'],
                'description' => $data['description'],
                'project_id' => $data['project_id'],
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'gl/journal-vouchers');

                $JournalVoucher->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            // Prepare Journal Voucher Items for Bulk Insert
            $items = [];

            if (! empty($data['accounts'])) {
                foreach ($data['accounts'] as $item) {
                    if (! empty($item['debit_amount'])) {
                        $items[] = [
                            'journal_voucher_id' => $JournalVoucher->id,
                            'account_id' => $item['account_id'],
                            'amount' => $item['debit_amount'],
                            'type' => 'DEBIT',
                            'created_by_id' => Auth::id(),
                            'updated_by_id' => Auth::id(),
                        ];
                    } elseif (! empty($item['credit_amount'])) {
                        $items[] = [
                            'journal_voucher_id' => $JournalVoucher->id,
                            'account_id' => $item['account_id'],
                            'amount' => $item['credit_amount'],
                            'type' => 'CREDIT',
                            'created_by_id' => Auth::id(),
                            'updated_by_id' => Auth::id(),
                        ];
                    }
                }

                JournalVoucherItem::insert($items);
            }

            DB::commit();

            return [
                'success' => true,
                'journalVoucher' => $JournalVoucher,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($type, $id, array $data)
    {

        try {
            $journalVoucher = $this->model->where('id', $id)->where('type', $type)->firstOrFail();

            DB::beginTransaction();

            $journalVoucher->update([
                'date' => formatDateYmd($data['date']),
                'refrence_number' => $data['refrence_number'],
                'type' => $data['type'],
                'description' => $data['description'],
                'project_id' => $data['project_id'],
                'updated_by_id' => Auth::id(),
                'updated_at' => now(),
            ]);

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'gl/journal-vouchers');

                // Check if attachment exists
                if ($journalVoucher->attachment) {
                    // update existing attachment
                    $journalVoucher->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    // create new attachment
                    $journalVoucher->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }

            // Prepare Journal Voucher Items for Bulk Insert
            $items = [];

            if (! empty($data['accounts'])) {

                JournalVoucherItem::where('journal_voucher_id', $journalVoucher->id)->delete();

                foreach ($data['accounts'] as $item) {
                    if (! empty($item['debit_amount'])) {
                        $items[] = [
                            'journal_voucher_id' => $journalVoucher->id,
                            'account_id' => $item['account_id'],
                            'amount' => $item['debit_amount'],
                            'type' => 'DEBIT',
                            'created_by_id' => Auth::id(),
                            'updated_by_id' => Auth::id(),
                        ];
                    } elseif (! empty($item['credit_amount'])) {
                        $items[] = [
                            'journal_voucher_id' => $journalVoucher->id,
                            'account_id' => $item['account_id'],
                            'amount' => $item['credit_amount'],
                            'type' => 'CREDIT',
                            'created_by_id' => Auth::id(),
                            'updated_by_id' => Auth::id(),
                        ];
                    }
                }

                JournalVoucherItem::insert($items);
            }

            DB::commit();

            return [
                'success' => true,
                'journalVoucher' => $journalVoucher,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete($type, $id)
    {
        Log::info($type.$id);
        $model = $this->model->findOrFail($id);
        $model->delete();

        return $model;
    }

    public function postjournalVoucher($type, $id, array $data)
    {
        try {

            $journalVoucher = $this->model->where('id', $id)->with(['journalVoucherItems'])->first();

            $total_debit = collect($journalVoucher->journalVoucherItems)
                ->where('type', 'DEBIT')
                ->sum('amount');

            $total_credit = collect($journalVoucher->journalVoucherItems)
                ->where('type', 'CREDIT')
                ->sum('amount');

            if (round($total_debit, 2) !== round($total_credit, 2)) {
                Log::info(sprintf('%.20F', $total_debit));
                Log::info(sprintf('%.20F', $total_credit));

                return [
                    'success' => false,
                    'message' => 'Debit amount and Credit amount must be equal.',
                ];
            }
            DB::beginTransaction();

            $journalVoucher->update([
                'status' => 'POSTED',
                'approved_by_id' => Auth::id(),
                'approved_date' => now(),
            ]);

            $transaction = Transaction::create([
                'company_id' => Auth::user()->company_id,
                'transactionable_id' => $journalVoucher->id,
                'transactionable_type' => JournalVoucher::class,
                'date' => $journalVoucher->date,
                'created_by_id' => Auth::id(),
                'updated_by_id' => Auth::id(),
            ]);

            // items transaction
            foreach ($journalVoucher->journalVoucherItems as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'chart_of_account_id' => $item->account_id,
                    'amount' => $item->amount,
                    'type' => $item->type,
                    'description' => $journalVoucher->description,
                    'reference' => $journalVoucher->code,
                ]);
            }

            DB::commit();

            return [
                'success' => true,
                'journalVoucher' => $journalVoucher,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getJournalVouchers()
    {
        $journalVouchers = $this->model->CompanyFilter()->where('status', 'POSTED')->get();
        if (! $journalVouchers) {
            return [
                'success' => false,
                'message' => 'Journal Vouchers not found.',
            ];
        }

        return [
            'success' => true,
            'data' => $journalVouchers,
        ];
    }
}
