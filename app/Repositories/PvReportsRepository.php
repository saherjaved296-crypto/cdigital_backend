<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use Illuminate\Support\Carbon;
use App\Models\PurchaseVoucher;
use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\PvReportsRepositoryInterface;

class PvReportsRepository implements PvReportsRepositoryInterface
{
    protected $model;

    public function __construct(PurchaseVoucher $model)
    {
        $this->model = $model;
    }

    public function pvBatchPrinting(array $data)
    {
        return $this->model
            ->whereBetween('id', [$data['from_pv_id'], $data['to_pv_id']])
            ->with([
                'vendor.customerAndVendors',
                'purchaseVoucherItems.account',
                'purchaseVoucherTaxes.tax.companyTaxAccount',
                'createdBy',
                'approvedBy',
                'company'
            ])
            ->get();
    }
    public function purchase_voucher_journal(array $data){
        $type = request('type');
        $purchase_voucher_id = request('purchase_voucher_id');
        $purchase_voucher_journal = 
        $this->model
        ->when(request('purchase_voucher_id'), function ($query, $purchase_voucher_id) {
                return $query->where('id', $purchase_voucher_id);
        })
        ->where('status','POSTED')
        ->when($type ?? null, function ($query, $type) use ($data) {
                if ($type === 'DAY') {
                    $query->whereDate('date', today());
                } elseif ($type === 'WEEK') {
                    $query->whereBetween('date', [
                        today()->subDays(6)->format('Y-m-d'),
                        today()->format('Y-m-d')
                    ]);
                } elseif ($type === 'MONTH') {
                    $query->whereBetween('date', [
                        today()->subDays(29)->format('Y-m-d'),
                        today()->format('Y-m-d')
                    ]);
                } elseif ($type === 'RANGE') {
                    if (!empty($data['from_date']) && !empty($data['to_date'])) {
                        $fromDate = formatDateYmd($data['from_date']);
                        $toDate = formatDateYmd($data['to_date']);
                        $query->whereBetween('date', [$fromDate, $toDate]);
                    }
                }
            })
        ->whereHas('transaction', function ($query) {
            // Ensures that the record has at least one related transaction
            $query->whereNotNull('id');
        })
        ->with('transaction.transaction_detail.chartOfAccount','vendor')
        ->get();

        if(!$purchase_voucher_journal){
            return [
            'success' => false,
            'message' => 'Purchase voucher JOurnal Record not found.'
            ];
        }
        return [
                'success' => true,
                'data' => $purchase_voucher_journal
        ];
       }
    public function accountPayableAgingSummery(array $data)
    {
        $query = $this->model
            ->with([
                'vendor.customerAndVendors',
                'company'
            ]);

        if (isset($data['type'])) {
            $type = $data['type'];

            if ($type === 'DAY') {
                $query->whereDate('date', today());
            } elseif ($type === 'WEEK') {
                $query->whereBetween('date', [
                    today()->subDays(6)->format('Y-m-d'),  // last 7 days including today
                    today()->format('Y-m-d')
                ]);
            } elseif ($type === 'MONTH') {
                $query->whereBetween('date', [
                    today()->subDays(29)->format('Y-m-d'),  // last 30 days including today
                    today()->format('Y-m-d')
                ]);
            } elseif ($type === 'RANGE') {
                if (!empty($data['from_date']) && !empty($data['to_date'])) {
                    $fromDate = formatDateYmd($data['from_date']);
                    $toDate = formatDateYmd($data['to_date']);
                    $query->whereBetween('date', [$fromDate, $toDate]);
                }
            }
        }

        if (!empty($data['vendor_account_id'])) {
            $query->where('vendor_account_id', $data['vendor_account_id']);
        }

        return $query->get();
    }
    public function accountPayableAgingDetail(array $data)
    {


        $currentDate = Carbon::now();

        $purchaseVoucherFilter = $this->getPurchaseVoucherFilter($data);

        

$records = ChartOfAccount::CompanyFilter()
    ->where('account_type', 'PAYABLE_ACCOUNT')
    ->when(!empty($data['vendor_account_id']), function ($query) use ($data) {
        $query->where('id', $data['vendor_account_id']);
    })
    ->whereHas('purchaseVoucher', $purchaseVoucherFilter)
    ->with([
        'purchaseVoucher' => function ($query) use ($purchaseVoucherFilter, $currentDate) {
            $purchaseVoucherFilter($query);
            $query->join('chart_of_accounts', 'purchase_vouchers.vendor_account_id', '=', 'chart_of_accounts.id')
                ->with([
                    'pvVbpvs' => function ($q) {
                        $q->whereHas('vendorBankPayment', function ($query) {
                            $query->where('status', 'POSTED');
                        })->with([
                            'vendorBankPayment' => function ($query) {
                                $query->where('status', 'POSTED');
                            }
                        ]);
                    }
                ])
                ->select([
                    'purchase_vouchers.*',
                    'chart_of_accounts.credit_days',
                    DB::raw('(purchase_vouchers.total_amount - purchase_vouchers.paid_amount) as balance_amount'),
                    DB::raw('CASE
                        WHEN DATEDIFF(?, DATE_ADD(purchase_vouchers.date, INTERVAL chart_of_accounts.credit_days DAY)) <= 0
                        THEN (purchase_vouchers.total_amount - purchase_vouchers.paid_amount)
                        ELSE 0
                    END as current_amount'),
                    DB::raw('CASE
                        WHEN DATEDIFF(?, DATE_ADD(purchase_vouchers.date, INTERVAL chart_of_accounts.credit_days DAY)) BETWEEN 1 AND 30
                        THEN (purchase_vouchers.total_amount - purchase_vouchers.paid_amount)
                        ELSE 0
                    END as amount_1_30'),
                    DB::raw('CASE
                        WHEN DATEDIFF(?, DATE_ADD(purchase_vouchers.date, INTERVAL chart_of_accounts.credit_days DAY)) BETWEEN 31 AND 45
                        THEN (purchase_vouchers.total_amount - purchase_vouchers.paid_amount)
                        ELSE 0
                    END as amount_31_45'),
                    DB::raw('CASE
                        WHEN DATEDIFF(?, DATE_ADD(purchase_vouchers.date, INTERVAL chart_of_accounts.credit_days DAY)) BETWEEN 46 AND 60
                        THEN (purchase_vouchers.total_amount - purchase_vouchers.paid_amount)
                        ELSE 0
                    END as amount_46_60'),
                    DB::raw('CASE
                        WHEN DATEDIFF(?, DATE_ADD(purchase_vouchers.date, INTERVAL chart_of_accounts.credit_days DAY)) > 60
                        THEN (purchase_vouchers.total_amount - purchase_vouchers.paid_amount)
                        ELSE 0
                    END as over_60_amount')
                ])
                ->addBinding($currentDate->format('Y-m-d'), 'select')
                ->addBinding($currentDate->format('Y-m-d'), 'select')
                ->addBinding($currentDate->format('Y-m-d'), 'select')
                ->addBinding($currentDate->format('Y-m-d'), 'select')
                ->addBinding($currentDate->format('Y-m-d'), 'select');
        }
    ])->get();

    $records->each(function ($vendor) {
        $vendor->total_pvs_amount = $vendor->purchaseVoucher->sum('total_amount');
        $vendor->total_pvs_paid_amount = $vendor->purchaseVoucher->sum('paid_amount');
        $vendor->current_sum = $vendor->purchaseVoucher->sum('current_amount');
        $vendor->sum_1_30 = $vendor->purchaseVoucher->sum('amount_1_30');
        $vendor->sum_31_45 = $vendor->purchaseVoucher->sum('amount_31_45');
        $vendor->sum_46_60 = $vendor->purchaseVoucher->sum('amount_46_60');
        $vendor->over_60_sum = $vendor->purchaseVoucher->sum('over_60_amount');
    });

        return $records;

        $records = ChartOfAccount::CompanyFilter()
            ->where('account_type', 'PAYABLE_ACCOUNT')
            ->when(!empty($data['vendor_account_id']), function ($query) use ($data) {
                $query->where('id', $data['vendor_account_id']);
            })
            ->whereHas('purchaseVoucher', $purchaseVoucherFilter)
            ->with([
                'purchaseVoucher' => function ($query) use ($purchaseVoucherFilter, $currentDate) {
                    $purchaseVoucherFilter($query);
                    $query->with([
                        'pvVbpvs' => function ($q) {
                            $q->whereHas('vendorBankPayment', function ($query) {
                                $query->where('status', 'POSTED');
                            })->with([
                                        'vendorBankPayment' => function ($query) {
                                            $query->where('status', 'POSTED');
                                        }
                                    ]);
                        }
                    ])
                        ->join('chart_of_accounts', 'purchase_vouchers.vendor_account_id', '=', 'chart_of_accounts.id')
                        ->selectRaw('purchase_vouchers.*,
                (purchase_vouchers.total_amount - purchase_vouchers.paid_amount) as balance_amount,
                CASE
                    WHEN DATEDIFF(?, purchase_vouchers.date) <= chart_of_accounts.credit_days 
                         AND (purchase_vouchers.total_amount - purchase_vouchers.paid_amount) <= chart_of_accounts.credit_limit 
                    THEN (purchase_vouchers.total_amount - purchase_vouchers.paid_amount)
                    ELSE 0
                END as current_amount,
                CASE
                    WHEN DATEDIFF(?, purchase_vouchers.date) BETWEEN 1 AND 30 
                         AND (DATEDIFF(?, purchase_vouchers.date) > chart_of_accounts.credit_days OR 
                         (purchase_vouchers.total_amount - purchase_vouchers.paid_amount) > chart_of_accounts.credit_limit)
                    THEN (purchase_vouchers.total_amount - purchase_vouchers.paid_amount)
                    ELSE 0
                END as amount_1_30,
                CASE
                    WHEN DATEDIFF(?, purchase_vouchers.date) BETWEEN 31 AND 45 
                    THEN (purchase_vouchers.total_amount - purchase_vouchers.paid_amount)
                    ELSE 0
                END as amount_31_45,
                CASE
                    WHEN DATEDIFF(?, purchase_vouchers.date) BETWEEN 46 AND 60 
                    THEN (purchase_vouchers.total_amount - purchase_vouchers.paid_amount)
                    ELSE 0
                END as amount_46_60,
                CASE
                    WHEN DATEDIFF(?, purchase_vouchers.date) > 60 
                    THEN (purchase_vouchers.total_amount - purchase_vouchers.paid_amount)
                    ELSE 0
                END as over_60_amount',
                            array_fill(0, 6, $currentDate->format('Y-m-d'))
                        );
                }
            ])
            ->withSum([
                'purchaseVoucher as total_pvs_amount' => function ($query) use ($purchaseVoucherFilter) {
                    $purchaseVoucherFilter($query);
                }
            ], 'total_amount')
            ->withSum([
                'purchaseVoucher as total_pvs_paid_amount' => function ($query) use ($purchaseVoucherFilter) {
                    $purchaseVoucherFilter($query);
                }
            ], 'paid_amount')
            ->withSum([
                'purchaseVoucher as current_sum' => function ($query) use ($currentDate, $purchaseVoucherFilter) {
                    $purchaseVoucherFilter($query);
                    $query->join('chart_of_accounts', 'purchase_vouchers.vendor_account_id', '=', 'chart_of_accounts.id')
                        ->whereRaw('DATEDIFF(?, purchase_vouchers.date) <= chart_of_accounts.credit_days 
                      AND (purchase_vouchers.total_amount - purchase_vouchers.paid_amount) <= chart_of_accounts.credit_limit',
                            [$currentDate->format('Y-m-d')]
                        );
                }
            ], DB::raw('(total_amount - paid_amount)'))
            ->withSum([
                'purchaseVoucher as sum_1_30' => function ($query) use ($currentDate, $purchaseVoucherFilter) {
                    $purchaseVoucherFilter($query);
                    $query->join('chart_of_accounts', 'purchase_vouchers.vendor_account_id', '=', 'chart_of_accounts.id')
                        ->where(function ($q) use ($currentDate) {
                            $q->whereRaw('DATEDIFF(?, purchase_vouchers.date) BETWEEN 1 AND 30', [$currentDate->format('Y-m-d')])
                                ->where(function ($q2) use ($currentDate) {
                                    $q2->whereRaw('DATEDIFF(?, purchase_vouchers.date) > chart_of_accounts.credit_days', [$currentDate->format('Y-m-d')])
                                        ->orWhereRaw('(purchase_vouchers.total_amount - purchase_vouchers.paid_amount) > chart_of_accounts.credit_limit');
                                });
                        });
                }
            ], DB::raw('(total_amount - paid_amount)'))
            ->withSum([
                'purchaseVoucher as sum_31_45' => function ($query) use ($currentDate, $purchaseVoucherFilter) {
                    $purchaseVoucherFilter($query);
                    $query->whereRaw('DATEDIFF(?, date) BETWEEN 31 AND 45', [$currentDate->format('Y-m-d')]);
                }
            ], DB::raw('(total_amount - paid_amount)'))
            ->withSum([
                'purchaseVoucher as sum_46_60' => function ($query) use ($currentDate, $purchaseVoucherFilter) {
                    $purchaseVoucherFilter($query);
                    $query->whereRaw('DATEDIFF(?, date) BETWEEN 46 AND 60', [$currentDate->format('Y-m-d')]);
                }
            ], DB::raw('(total_amount - paid_amount)'))
            ->withSum([
                'purchaseVoucher as over_60_sum' => function ($query) use ($currentDate, $purchaseVoucherFilter) {
                    $purchaseVoucherFilter($query);
                    $query->whereRaw('DATEDIFF(?, date) > 60', [$currentDate->format('Y-m-d')]);
                }
            ], DB::raw('(total_amount - paid_amount)'))
            ->get();

        return $records;


    }

    public function accountPayableOverCreditLimit(array $data)
    {
        $purchaseVoucherFilter = $this->getPurchaseVoucherFilter($data);

        $records = ChartOfAccount::CompanyFilter()
            ->where('account_type', 'PAYABLE_ACCOUNT')
            ->when(!empty($data['vendor_account_id']), function ($query) use ($data) {
                $query->where('id', $data['vendor_account_id']);
            })
            ->whereHas('purchaseVoucher', $purchaseVoucherFilter)
            ->withSum([
                'purchaseVoucher as total_outstanding' => function ($query) use ($purchaseVoucherFilter) {
                    $purchaseVoucherFilter($query);
                }
            ], DB::raw('(total_amount - paid_amount)'))
            ->havingRaw('credit_limit < total_outstanding')
            ->get()
            ->map(function ($account) {
                $account->over_limit = $account->total_outstanding - $account->credit_limit;
                return $account;
            });

        return $records;

    }
    public function accountPayableOverDueInvoices(array $data): mixed
    {
        // Define the common filter for overdue vouchers
        $overdueFilter = function ($query) {
            $query->where('status', 'POSTED')
                ->whereColumn('total_amount', '!=', 'paid_amount')
                ->where(function ($q) {
                    $q->where(function ($subQuery) {
                        $subQuery->whereHas('vendor', function ($vendorQuery) {
                            $vendorQuery->where('credit_days', '>', 0);
                        })
                            ->whereRaw('DATE_ADD(purchase_vouchers.date, INTERVAL (SELECT credit_days FROM chart_of_accounts WHERE id = purchase_vouchers.vendor_account_id) DAY) < CURDATE()');
                    })->orWhere(function ($subQuery) {
                        $subQuery->whereHas('vendor', function ($vendorQuery) {
                            $vendorQuery->where('credit_days', '<=', 0)
                                ->orWhereNull('credit_days');
                        })
                            ->whereDate('date', '<', now()->format('Y-m-d'));
                    });
                });
        };

        $records = ChartOfAccount::CompanyFilter()
            ->where('account_type', 'PAYABLE_ACCOUNT')
            ->when(!empty($data['vendor_account_id']), function ($query) use ($data) {
                $query->where('id', $data['vendor_account_id']);
            })
            ->whereHas('purchaseVoucher', $overdueFilter)
            // Correct withSum syntax without aliasing in the column parameter
            ->withSum(['purchaseVoucher' => $overdueFilter], 'total_amount')
            ->withSum(['purchaseVoucher' => $overdueFilter], 'paid_amount')
            ->with([
                'purchaseVoucher' => function ($query) use ($overdueFilter) {
                    $overdueFilter($query);
                    $query->select('*')
                        ->selectRaw('
                    CASE 
                        WHEN (SELECT credit_days FROM chart_of_accounts WHERE id = purchase_vouchers.vendor_account_id) > 0 
                        THEN DATE_ADD(purchase_vouchers.date, INTERVAL (SELECT credit_days FROM chart_of_accounts WHERE id = purchase_vouchers.vendor_account_id) DAY)
                        ELSE purchase_vouchers.date
                    END AS due_date
                ');
                }
            ])
            ->get();

        // Rename the sum columns and calculate outstanding amount
        $records->each(function ($record) {
            $record->total_pvs_amount = $record->purchase_voucher_sum_total_amount;
            $record->total_pvs_paid_amount = $record->purchase_voucher_sum_paid_amount;
            $record->total_pvs_outstanding_amount = $record->total_pvs_amount - $record->total_pvs_paid_amount;

            // Remove the auto-generated sum columns if desired
            unset($record->purchase_voucher_sum_total_amount);
            unset($record->purchase_voucher_sum_paid_amount);
        });

        return $records;
    }

    protected function getPurchaseVoucherFilter($data)
    {
        return function ($query) use ($data) {
            return $query->when($data['type'] ?? null, function ($query, $type) use ($data) {
                if ($type === 'DAY') {
                    $query->whereDate('date', today());
                } elseif ($type === 'WEEK') {
                    $query->whereBetween('date', [
                        today()->subDays(6)->format('Y-m-d'),
                        today()->format('Y-m-d')
                    ]);
                } elseif ($type === 'MONTH') {
                    $query->whereBetween('date', [
                        today()->subDays(29)->format('Y-m-d'),
                        today()->format('Y-m-d')
                    ]);
                } elseif ($type === 'RANGE') {
                    if (!empty($data['from_date']) && !empty($data['to_date'])) {
                        $fromDate = formatDateYmd($data['from_date']);
                        $toDate = formatDateYmd($data['to_date']);
                        $query->whereBetween('date', [$fromDate, $toDate]);
                    }
                }
            })
                ->whereColumn('total_amount', '!=', 'paid_amount')
                ->where('status', 'POSTED');
        };
    }

}
