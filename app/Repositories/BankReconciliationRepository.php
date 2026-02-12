<?php

namespace App\Repositories;

use App\Models\AssetDesposal;
use App\Models\BankCheque;
use App\Models\CustomerBankReceipt;
use App\Models\CustomerRefundVoucher;
use App\Models\OtherBankPayment;
use App\Models\OtherBankReceipt;
use App\Models\VendorBankPayment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\BankTransferVoucherItem;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use App\Repositories\Interfaces\BankReconciliationRepositoryInterface;
use Illuminate\Support\Facades\Log;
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
        $asOnDate = formatDateYmd($data['as_on_date'] ?? null);

        $cheques = BankCheque::companyFilter()
            ->where('bank_account_id', $bankAccountId)
            ->when($asOnDate, function ($query) use ($asOnDate) {
                $query->whereBetween('chequable_date', getFinancialYearRange($asOnDate));
            })
            ->with([
                'chequable' => function ($morphTo) {
                    $morphTo->morphWith([
                        VendorBankPayment::class => ['chartOfAccount'],
                        OtherBankPayment::class => ['purchaseRequisition.vendor'],
                        CustomerRefundVoucher::class => ['customer'],
                        AssetDesposal::class => ['bankAccount'],
                        BankTransferVoucherItem::class => ['bankTransferVoucher'],
                        CustomerBankReceipt::class => ['customer'],
                        // OtherBankReceipt::class => ['customer'],  There is no such relationship
                    ]);
                }
            ])
            ->select(['id', 'type', 'cheque_amount', 'chequable_type', 'chequable_id', 'chequable_date' ,'cheque_number', 'bank_account_id', 'status'])
            ->get();

        $bookBalance = round($cheques->filter(function (BankCheque $bankCheque) {
                return $bankCheque->type==='DEBIT';
            })->sum('cheque_amount')- $cheques->filter(function (BankCheque $bankCheque) {
                return $bankCheque->type==='CREDIT';
            })->sum('cheque_amount'), 2);

        $debits = $cheques->filter(function ($cheque) {
            return $cheque->type === 'DEBIT' && $cheque->status === 'NON_PRESENTED';
        })->sortBy('chequable_date')->values();
        $credits = $cheques->filter(function ($cheque) {
            return $cheque->type === 'CREDIT' && $cheque->status === 'NON_PRESENTED';
        })->sortBy('chequable_date')->values();

        $bankBalance = round($bookBalance+$credits->sum('cheque_amount')-$debits->sum('cheque_amount'), 2);
        return [
            'success' => true,
            'data' => [
                'book_balance' => $bookBalance,
                'debits' => $debits->toArray(),
                'credits' => $credits->toArray(),
                'bank_statement' => $bankBalance,
            ]
        ];
    }
}
