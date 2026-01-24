<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use App\Models\JournalVoucher;
use App\Models\OperatingAgreementInstallment;
use App\Models\RentalBankPaymentVoucher;
use App\Repositories\Interfaces\RentalBankPaymentVoucherRepositoryInterface;
use App\Services\Base64FileUploader;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RentalBankPaymentVoucherRepository implements RentalBankPaymentVoucherRepositoryInterface
{
    protected $model;

    public function __construct(RentalBankPaymentVoucher $model)
    {
        $this->model = $model;
    }

    public function getNextCode()
    {
        return generateCode('rental_bank_payment_vouchers', 'RBPV')['code'];
    }

    public function getVendorExpensedPayments($vendorId)
    {
        $rentals = OperatingAgreementInstallment::where(function ($query) use ($vendorId) {
            $query->whereHas('agreement', function ($subQuery) use ($vendorId) {
                $subQuery->where('vendor_id', $vendorId);
            });
        })->where(function ($query) {
            $query->where('status', 'POSTED');
            $query->whereNotNull('journal_voucher_id');
            $query->whereNotNull('rental_expense_voucher_id');
            $query->whereNull('rbpv_id');
        })->with('agreement.vendor.chartOfAccount')->get()->map(function ($rental) {
            $tax_rate = $rental->agreement?->vendor?->chartOfAccount?->rate ?? 0;
            $tax_amount = round($rental->installment_amount * $tax_rate / 100, 2);

            return [
                ...$rental->toArray(),
                'installment_amount' => round($rental->installment_amount, 2),
                'tax_amount' => $tax_amount,
                'net_payable' => round($rental->installment_amount - $tax_amount, 2),
            ];
        });

        return [
            'data' => $rentals,
            'success' => true,
            'message' => '',
        ];
    }

    public function all()
    {
        $status = request()->get('status', '');
        $itemsPerPage = (int) request('itemsPerPage', 10);
        $search = request('search');

        if ($itemsPerPage < 1 || $itemsPerPage > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }

        $rbpvs = $this->model->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })->when($search, function ($query) use ($search) {
            $query->where('code', 'LIKE', "%{$search}%");
            // $query->orWhere('reference_number', 'LIKE', "%{$search}%");
            $query->orWhere('description', 'LIKE', "%{$search}%");
        })->with([
            'bank:id,name',
            'attachment',
            'reason:id,reasonable_id,reasonable_id,reason',
        ])->paginate($itemsPerPage)->appends(request()->query());

        return [
            'data' => $rbpvs,
            'success' => true,
            'message' => '',
        ];
    }

    public function find($id)
    {
        $rbpv = $this->model->findOrFail($id);
        $rbpv->load([
            'createdBy',
            'updatedBy',
            'approvedBy',
            'vendor' => function ($query) {
                $query->select('id', 'name', 'chart_of_account_id');
                $query->with(['chartOfAccount' => function ($subQuery) {
                    $subQuery->select('id', 'name', 'account_number');
                }]);
            },
            'bank:id,name,account_number',
            'installments.agreement',
            'attachment',
        ]);

        return [
            'data' => $rbpv,
            'message' => '',
            'success' => true,
        ];
    }

    public function getJvAccounts()
    {
        return [
            'rentalSupplierTaxAccount' => ChartOfAccount::whereHas('accountCategory', function ($query) {
                $query->whereName('Rental Supplier Tax');
            })->first(),
            'investorExpenseAccount' => ChartOfAccount::whereHas('accountCategory', function ($query) {
                $query->whereName('Investor Expense');
            })->first(),
        ];
    }

    public function create(array $data)
    {
        try {
            DB::beginTransaction();
            $code = generateCode('rental_bank_payment_vouchers', 'RBPV');
            $data['code'] = $code['code'];
            $data['number'] = $code['number'];
            $data['company_id'] = Auth::user()?->company_id;
            $data['date'] = Carbon::parse($data['date']);
            $rbpv = $this->model->create($data);
            foreach ($data['installments'] as $rental) {
                if (in_array($rental['id'], $data['selected'])) {
                    $obj = OperatingAgreementInstallment::findOrFail($rental['id']);
                    $obj->update([
                        'tax_amount' => $rental['tax_amount'],
                        'net_payable' => $rental['net_payable'],
                        'rbpv_id' => $rbpv->id,
                        'updated_by_id' => Auth::id(),
                    ]);
                }
            }

            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'rbpv');

                $rbpv->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }
            DB::commit();

            return [
                'data' => $rbpv,
                'success' => true,
                'message' => 'Rental Bank Payment voucher created successfuly.',
            ];
        } catch (Exception $ex) {
            DB::rollback();

            return [
                'data' => null,
                'success' => false,
                'message' => $ex->getMessage().' at line'.$ex->getLine(),
            ];
        }
    }

    public function update($id, array $data)
    {
        try {
            DB::beginTransaction();
            $data['date'] = Carbon::parse($data['date']);
            $rbpv = $this->model->findOrFail($id);
            $rbpv->update($data);
            foreach ($data['installments'] as $rental) {
                if (in_array($rental['id'], $data['selected'])) {
                    $obj = OperatingAgreementInstallment::findOrFail($rental['id']);
                    $obj->update([
                        'tax_amount' => $rental['tax_amount'],
                        'net_payable' => $rental['net_payable'],
                        'rbpv_id' => $rbpv->id,
                        'updated_by_id' => Auth::id(),
                    ]);
                }
            }
            if (! empty(request()->attachment)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload(request()->attachment, 'rbpv');

                $rbpv->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }
            DB::commit();

            return [
                'data' => $rbpv,
                'success' => true,
                'message' => 'Rental Bank Payment voucher updated successfuly.',
            ];
        } catch (Exception $ex) {
            DB::rollback();

            return [
                'data' => null,
                'success' => false,
                'message' => $ex->getMessage().' at line'.$ex->getLine(),
            ];
        }
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();

        return [
            'data' => null,
            'success' => false,
            'message' => 'Rental Payment voucher deleted successfuly.',
        ];
    }

    public function postVoucher($id)
    {
        try {
            DB::beginTransaction();

            $rbpv = $this->model->findOrFail($id);
            $accounts = $this->getJvAccounts();
            if (! $accounts['rentalSupplierTaxAccount']) {
                throw new Exception("No Account found with category name: 'Rental Supplier Tax'");
            }

            if (! $accounts['investorExpenseAccount']) {
                throw new Exception("No Account found with category name: 'Investor Expense'");
            }

            $jvRepo = new JournalVoucherRepository(new JournalVoucher);
            $jvData = [
                'date' => now()->format('Y-m-d'),
                'refrence_number' => $rbpv->code,
                'type' => 'JOURNAL_VOUCHER',
                'description' => 'Posting of Rental Bank Payment Voucher',
                'accounts' => [
                    // Vendor Account
                    [
                        'account_id' => $rbpv->vendor->chart_of_account_id,
                        'credit_amount' => null,
                        'debit_amount' => $rbpv->total_amount,
                        'type' => 'DEBIT',
                    ],
                    // Bank Account
                    [
                        'account_id' => $rbpv->bank_account_id,
                        'credit_amount' => $rbpv->cheque_amount,
                        'debit_amount' => null,
                        'type' => 'CREDIT',
                    ],
                ],
            ];
            // Rental Supplier Tax Account
            if ($rbpv->tax_amount > 0) {
                $jvData['accounts'][] = [
                    'account_id' => $accounts['rentalSupplierTaxAccount']['id'],
                    'credit_amount' => $rbpv->tax_amount,
                    'debit_amount' => null,
                    'type' => 'CREDIT',
                ];
            }
            // Investor Expense Account
            if ($rbpv->investor_expense > 0) {
                $jvData['accounts'][] = [
                    'account_id' => $accounts['investorExpenseAccount']['id'],
                    'credit_amount' => $rbpv->investor_expense,
                    'debit_amount' => null,
                    'type' => 'CREDIT',
                ];
            }

            $result = $jvRepo->create('JOURNAL_VOUCHER', $jvData);
            if (! $result['success']) {
                throw new Exception(
                    $result['message']
                );
            }
            // Get newly created JV and Post using jvRepository
            $jv = $result['journalVoucher'];
            $result = $jvRepo->postjournalVoucher('JOURNAL_VOUCHER', $jv->id, []);

            // Through error if failed
            if (! $result['success']) {
                throw new Exception(
                    $result['message']
                );
            }

            $rbpv->update([
                'status' => 'POSTED',
                'journal_voucher_id' => $jv->id,
                'updated_by_id' => Auth::id(),
            ]);

            DB::commit();

            return [
                'data' => $rbpv,
                'success' => true,
                'message' => 'Rental Bank Payment voucher posted successfuly.',
            ];
        } catch (Exception $ex) {
            DB::rollback();

            return [
                'data' => null,
                'success' => false,
                'message' => $ex->getMessage().' at line '.$ex->getLine(),
            ];
        }
    }

    public function unpostVoucher($id)
    {
        try {
            DB::beginTransaction();

            $rbpv = $this->model->findOrFail($id);
            $rbpv->load('journalVoucher');
            $jv = $rbpv->journalVoucher;
            $jv->delete();

            $rbpv->update([
                'status' => 'PENDING',
                'journal_voucher_id' => null,
            ]);
            DB::commit();

            return [
                'data' => $rbpv,
                'success' => true,
                'message' => 'Rental Bank Payment voucher unposted successfuly.',
            ];
        } catch (Exception $ex) {
            DB::rollback();

            return [
                'data' => null,
                'success' => false,
                'message' => $ex->getMessage().' at line'.$ex->getLine(),
            ];
        }
    }
}
