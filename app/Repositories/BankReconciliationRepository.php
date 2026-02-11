<?php

namespace App\Repositories;

use App\Models\BankCheque;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\BankTransferVoucherItem;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use App\Repositories\Interfaces\BankReconciliationRepositoryInterface;
use Illuminate\Support\Facades\Schema;

class BankReconciliationRepository implements BankReconciliationRepositoryInterface
{
    protected $model;

    public function __construct(BankCheque  $model)
    {
        $this->model = $model;
    }

    public function getBankAccountBalance($bankAccountId)
    {
        return (float) BankCheque::query()
            ->withBalance($bankAccountId)
            ->value('balance');
    }

    public function getBankCheques($type = 'DEBIT')
    {
        $voucherDateInput = request()->input('voucher_date');
        $cheque_amount = request()->input('cheque_amount');
        $cheque_number = request()->input('cheque_number');

        $voucherDate = $voucherDateInput
            ? Carbon::createFromFormat('d-m-Y', $voucherDateInput)->format('Y-m-d')
            : null;

        $cheques = BankCheque::companyFilter()
            ->where('bank_account_id', request()->input('bank_account_id'))
            ->where('status', request()->input('status'))
            ->when($cheque_amount, function ($query) use($cheque_amount) {
                return $query->where('cheque_amount', $cheque_amount);
            })->when($cheque_number, function ($query) use($cheque_number) {
                return $query->where('cheque_number', $cheque_number);
            })->where('type', $type)

            /**
             * 🔥 DATE FILTER WITH SPECIAL TWIST
             */
            ->when($voucherDate, function ($query) use ($voucherDate) {

                $query->where(function ($q) use ($voucherDate) {

                    /**
                     * CASE 1:
                     * All chequable models EXCEPT BankTransferVoucherItem
                     * → filter on chequable.date
                     */
                    $q->whereHasMorph(
                        'chequable',
                        '*', // all morph types
                        function ($morphQuery, $type) use ($voucherDate) {

                            if ($type !== BankTransferVoucherItem::class) {
                                $morphQuery->whereDate('date', $voucherDate);
                            }
                        }
                    );

                    /**
                     * CASE 2:
                     * BankTransferVoucherItem
                     * → filter on bankTransferVoucher.date
                     */
                    $q->orWhereHasMorph(
                        'chequable',
                        [BankTransferVoucherItem::class],
                        function ($morphQuery) use ($voucherDate) {
                            $morphQuery->whereHas('bankTransferVoucher', function ($q2) use ($voucherDate) {
                                $q2->whereDate('date', $voucherDate);
                            });
                        }
                    );
                });
            })

            ->with([
                'chequable' => function (MorphTo $morphTo) {
                    $morphTo->morphWith([
                        BankTransferVoucherItem::class => ['bankTransferVoucher']
                    ]);
                }
            ])
            ->get();

        return $cheques;
    }

    public function update(array $data)
    {
        // return $data;
        try {
            DB::beginTransaction();

            if (!empty($data['cheques'])) {
                foreach ($data['cheques'] as $cheque) {
                    BankCheque::where('id', $cheque['cheque_id'])->update([
                        'presented_date' => $cheque['is_selected'] ? formatDateYmd($cheque['presented_date']) : null,
                        'status' => $cheque['is_selected'] ? 'PRESENTED' : 'NON_PRESENTED',
                        'updated_by_id' => Auth::id(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        return $this->model
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'LIKE', "%{$search}%");
            })->paginate($itemsPerPage);
    }



    public function ValidateChequeNumber($bank_account_id)
    {
        $model = $this->model->companyFilter()
            ->where('bank_account_id', $bank_account_id)
            ->where('cheque_number', request('cheque_number'))
            ->when(request('cheque_id'), function ($query) {
                return $query->whereNot('id', request('cheque_id'));
            })
            ->first();
        if ($model) {
            return [
                'success' => false,
                'message' => 'Cheque number already exists.'
            ];
        }
        return [
            'success' => true,
            'data' => null,
        ];
    }

    public function getBankStatement($bankAccountId, $data=null)
    {
        $cheques = BankCheque::companyFilter()
            ->where('bank_account_id', $bankAccountId)->with(['chequable'])->get();

        $debits = $cheques->filter(function ($cheque) {
            return $cheque->type === 'DEBIT' && $cheque->status === 'NON_PRESENTED';
        })->values();
        $credits = $cheques->filter(function ($cheque) {
            return $cheque->type === 'CREDIT' && $cheque->status === 'NON_PRESENTED';
        })->values();
        return [
            'success' => true,
            'data' => [
                'book_balance' => round($cheques->sum('cheque_amount'), 2),
                'debits' => $debits->toArray(),
                'credits' => $credits->toArray(),
                'bank_statement' => round($cheques->where('status', '=','PRESENTED')->sum('cheque_amount'), 2),
            ]
        ];
    }
}
