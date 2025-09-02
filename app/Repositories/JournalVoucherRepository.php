<?php

namespace App\Repositories;

use App\Models\Projectable;
use App\Models\Transaction;
use App\Models\JvItemProject;
use App\Models\JournalVoucher;
use App\Models\TransactionDetail;
use App\Models\JournalVoucherItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\JournalVoucherRepositoryInterface;

class JournalVoucherRepository implements JournalVoucherRepositoryInterface
{
    protected $model;

    public function __construct(JournalVoucher $model)
    {
        $this->model = $model;
    }

    public function all($type, $itemsPerPage, $search)
    {
        $status =  request()->get('status', '');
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
                'journalVoucherItems.jvItemProjects',
                'journalVoucherItems.extensionable',
                'attachment',
                'createdBy',
                'approvedBy'
            ]
        )
            ->when(is_numeric($id), function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->when($searchCode, function ($query) use ($searchCode) {
                $query->where('code', $searchCode);
            })
            ->first();

        if (!$journalVoucher) {
            return [
                'success' => false,
                'message' => 'Journal Voucher not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $journalVoucher
        ];
    }

    public function create($type, array $data)
    {
        // return [
        //     'success' => true,
        //     'journalVoucher' => $data
        // ];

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
                'description'          => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'gl/journal-vouchers');

                $JournalVoucher->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            if (!empty($data['accounts'])) {
                foreach ($data['accounts'] as $account) {
                    $jvItem = JournalVoucherItem::create([
                        'journal_voucher_id' => $JournalVoucher->id,
                        'account_id'         => $account['account_id'],
                        'amount'             => $account['debit_amount'] ?? $account['credit_amount'],
                        'type'               => ($account['debit_amount'] ? 'DEBIT' : 'CREDIT'),
                        'created_by_id'      => Auth::id(),
                        'updated_by_id'      => Auth::id(),
                    ]);

                    if (!empty($account['extensions'])) {
                        foreach ($account['extensions'] as $extension) {
                            $jvItem->extensionable()->create([
                                'company_id' => Auth::user()->company_id,
                                'extension_id' => $extension['extension_id'],
                                'project_id' => $extension['project_id'] ?? null,
                                'project_site_id' => $extension['project_site_id'] ?? null,
                                'amount' => $extension['amount'],
                                'km_quantity' => $extension['km_quantity'],
                                'description' => $extension['description'],
                                'date' => formatDateYmd($extension['date']),
                                'created_by_id'    => Auth::id(),
                                'updated_by_id'    => Auth::id(),
                            ]);

                            if($extension['project_id'] && $extension['project_id'] != null){   
                                $JournalVoucher->projectable()->create([
                                    'company_id' => Auth::user()->company_id,
                                    'project_id' => $extension['project_id'],
                                    'projectable_id' => $JournalVoucher->id,
                                    'projectable_type' => JournalVoucher::class,
                                    'amount' => $extension['amount'],
                                    'type' => 'DEBIT',
                                    'date' => formatDateYmd($data['date']),
                                    'created_by_id'    => Auth::id(),
                                    'updated_by_id'    => Auth::id(),
                                ]);
                            }
                        }
                    }
                }
            }


            DB::commit();
            return [
                'success' => true,
                'journalVoucher' => $JournalVoucher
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
            if( !$journalVoucher) {
                return [
                    'success' => false,
                    'message' => 'Journal Voucher not found.'
                ];
            }
            if ($journalVoucher->status == 'POSTED') {
                return [
                    'success' => false,
                    'message' => "Journal Voucher already POSTED, cannot be updated."
                ];
            }

            DB::beginTransaction();

            $journalVoucher->update([
                'date' => formatDateYmd($data['date']),
                'refrence_number' => $data['refrence_number'],
                'type' => $data['type'],
                'description'          => $data['description'],
                'updated_by_id'    => Auth::id(),
                'updated_at'       => now(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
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
            $items = JournalVoucherItem::where('journal_voucher_id', $id)->get();

            foreach ($items as $item) {
                $item->extensionable()->forceDelete();
                $item->forceDelete();
            }

            $journalVoucher->projectable()->forceDelete();

            if (!empty($data['accounts'])) {
                foreach ($data['accounts'] as $account) {
                    $jvItem = JournalVoucherItem::create([
                        'journal_voucher_id' => $id,
                        'account_id'         => $account['account_id'],
                        'amount'             => $account['debit_amount'] ?? $account['credit_amount'],
                        'type'               => ($account['debit_amount'] ? 'DEBIT' : 'CREDIT'),
                        'created_by_id'      => Auth::id(),
                        'updated_by_id'      => Auth::id(),
                    ]);

                    if (!empty($account['extensions'])) {
                        foreach ($account['extensions'] as $extension) {
                            $jvItem->extensionable()->create([
                                'company_id' => Auth::user()->company_id,
                                'extension_id' => $extension['extension_id'],
                                'project_id' => $extension['project_id'] ?? null,
                                'project_site_id' => $extension['project_site_id'] ?? null,
                                'amount' => $extension['amount'],
                                'km_quantity' => $extension['km_quantity'],
                                'description' => $extension['description'],
                                'date' => formatDateYmd($extension['date']),
                                'created_by_id'    => Auth::id(),
                                'updated_by_id'    => Auth::id(),
                            ]);

                            if($extension['project_id'] && $extension['project_id'] != null){  
                                $journalVoucher->projectable()->create([
                                    'company_id' => Auth::user()->company_id,
                                    'project_id' => $extension['project_id'],
                                    'projectable_id' => $journalVoucher->id,
                                    'projectable_type' => JournalVoucher::class,
                                    'amount' => $extension['amount'],
                                    'type' => 'DEBIT',
                                    'date' => formatDateYmd($data['date']),
                                    'created_by_id'    => Auth::id(),
                                    'updated_by_id'    => Auth::id(),
                                ]);
                            }
                        }
                    }
                }
            }

            // if (!empty($data['accounts'])) {
            //     foreach ($data['accounts'] as $account) {
            //         if (!empty($account['debit_amount'])) {
            //             $jvItem = JournalVoucherItem::create([
            //                 'journal_voucher_id' => $journalVoucher->id,
            //                 'account_id'         => $account['account_id'],
            //                 'amount'             => $account['debit_amount'],
            //                 'type'               => 'DEBIT',
            //                 'created_by_id'      => Auth::id(),
            //                 'updated_by_id'      => Auth::id(),
            //             ]);
            //             if (!empty($account['projects'])) {
            //                 foreach ($account['projects'] as $key => $project) {
            //                     if (!empty($project['debit_amount'])) {
            //                         JvItemProject::create([
            //                             'jv_item_id' => $jvItem->id,
            //                             'project_id' => $project['project_id'],
            //                             'amount'     => $project['debit_amount'],
            //                             'type'       => 'DEBIT',
            //                             'created_by_id'      => Auth::id(),
            //                             'updated_by_id'      => Auth::id(),
            //                         ]);

            //                         $journalVoucher->projectable()->update([
            //                             'project_id' => $project['project_id'],
            //                             'amount' => $project['debit_amount'],
            //                             'date' => formatDateYmd($data['date']),
            //                             'updated_by_id'    => Auth::id(),
            //                         ]);
            //                     }
            //                 }
            //             }
            //         } elseif (!empty($account['credit_amount'])) {
            //             $jvItem = JournalVoucherItem::create([
            //                 'journal_voucher_id' => $journalVoucher->id,
            //                 'account_id'         => $account['account_id'],
            //                 'amount'             => $account['credit_amount'],
            //                 'type'               => 'CREDIT',
            //                 'created_by_id'      => Auth::id(),
            //                 'updated_by_id'      => Auth::id(),
            //             ]);
            //             if (!empty($account['projects'])) {
            //                 foreach ($account['projects'] as $key => $project) {
            //                     if (!empty($project['credit_amount'])) {
            //                         JvItemProject::create([
            //                             'jv_item_id' => $jvItem->id,
            //                             'project_id' => $project['project_id'],
            //                             'amount'     => $project['credit_amount'],
            //                             'type'       => 'CREDIT',
            //                             'created_by_id'      => Auth::id(),
            //                             'updated_by_id'      => Auth::id(),
            //                         ]);

            //                         $journalVoucher->projectable()->update([
            //                             'project_id' => $project['project_id'],
            //                             'amount' => $project['credit_amount'],
            //                             'date' => formatDateYmd($data['date']),
            //                             'updated_by_id'    => Auth::id(),
            //                         ]);
            //                     }
            //                 }
            //             }
            //         }
            //     }
            // }

            DB::commit();
            return [
                'success' => true,
                'journalVoucher' => $journalVoucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete($type, $id)
    {
        Log::info($type . $id);
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }

    public function postjournalVoucher($type, $id, array $data)
    {
        try {

            $journalVoucher = $this->model->where('id', $id)->with(['journalVoucherItems'])->first();

            $total_debit = (float) collect($journalVoucher->journalVoucherItems)
                ->where('type', 'DEBIT')
                ->sum('amount');

            $total_credit = (float) collect($journalVoucher->journalVoucherItems)
                ->where('type', 'CREDIT')
                ->sum('amount');


            if ($total_debit != $total_credit) {
                return [
                    'success' => false,
                    'message' => "Debit amount and Credit amount must be equal."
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
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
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
                'journalVoucher' => $journalVoucher
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getJournalVouchers()
    {
        $journalVouchers = $this->model->CompanyFilter()->where('status', 'POSTED')->get();
        if (!$journalVouchers) {
            return [
                'success' => false,
                'message' => 'Journal Vouchers not found.'
            ];
        }
        return [
            'success' => true,
            'data' => $journalVouchers,
        ];
    }
}
