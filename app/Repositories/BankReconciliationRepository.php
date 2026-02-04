<?php

namespace App\Repositories;

use App\Models\BankCheque;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\BankTransferVoucherItem;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use App\Repositories\Interfaces\BankReconciliationRepositoryInterface;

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

    public function getBankCheques($type='DEBIT')
    {
        return BankCheque::companyFilter()
            ->where('bank_account_id', request()->input('bank_account_id'))
            ->where('status', request()->input('status'))
            ->when(request()->has('cheque_number'), function ($query) {
                $query->where('cheque_number', request()->input('cheque_number'));
            })
            ->where('type', $type)
            ->with([
            'chequable' => function (MorphTo $morphTo) {
                $morphTo->morphWith([
                    BankTransferVoucherItem::class => ['bankTransferVoucher']
                ]);
            }
        ])->get();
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
}
