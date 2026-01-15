<?php

namespace App\Repositories;

use App\Models\AccountCategory;
use App\Models\ChartOfAccount;
use App\Models\JournalVoucher;
use App\Models\OperatingAgreementInstallment;
use App\Models\RentalExpenseVoucher;
use App\Repositories\Interfaces\RentalExpenseVoucherRepositoryInterface;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RentalExpenseVoucherRepository implements RentalExpenseVoucherRepositoryInterface
{
    protected $model;

    public function __construct(RentalExpenseVoucher $model)
    {
        $this->model = $model;
    }

    public function getDueInstallments($period)
    {
        $dueInstallments = OperatingAgreementInstallment::where(function ($query) use ($period) {
            $query->whereHas('agreement', function ($sq) {
                $sq->whereStatus('POSTED');
            })->where(function ($query) use ($period) {
                $query->whereDate('period', '=', $period);
                $query->whereDate('due_date', '<=', today());
                $query->where('status', 'PENDING');
                $query->whereNull('rental_expense_voucher_id');
            });
        })->with('agreement.vendor')->get();

        return $dueInstallments;
    }

    public function all()
    {
        $status = request()->get('status', '');
        $itemsPerPage = (int) request('itemsPerPage', 10);
        $search = request('search');

        if ($itemsPerPage < 1 || $itemsPerPage > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }

        $rentals = OperatingAgreementInstallment::where(function ($query) use ($status, $search) {
            $query->whereHas('agreement', function ($AgreemeentQuery) use ($search) {
                $AgreemeentQuery->whereStatus('POSTED')->CompanyFilter();
                $AgreemeentQuery->when($search, function ($query) use ($search) {
                    $query->where('code', 'LIKE', "%{$search}%");
                    $query->orWhere('reference_number', 'LIKE', "%{$search}%");
                    $query->orWhere('description', 'LIKE', "%{$search}%");
                });
            })->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            });
        })->with([
            'agreement.vendor',
            'journalVoucher:id,code'])->orderBy('due_date')->paginate($itemsPerPage)
            ->appends(request()->query());

        return $rentals;
    }

    public function create($data)
    {
        try {

            $jvRepo = new JournalVoucherRepository(new JournalVoucher);
            $code = generateCode('rental_expense_vouchers', 'REV');
            $data['code'] = $code['code'];
            $data['number'] = $code['number'];
            $data['company_id'] = Auth::user()->company_id ?? null;
            $data['date'] = Carbon::now();

            DB::beginTransaction();
            $rev = RentalExpenseVoucher::create($data);
            foreach ($data['installments'] as $rentalId) {

                Log::info($rentalId);
                $rental = OperatingAgreementInstallment::findOrFail($rentalId);
                $rental->load(['agreement.vendor']);
                $category = AccountCategory::firstOrFail('id', $rental->agreement->account_category_id);

                $expenseAccount = ChartOfAccount::where('account_category_id', $category->id)->first();
                if (! $expenseAccount) {
                    throw new Exception("No Account found with Category Name : {$category->name}");
                }

                $vendorAccount = ChartOfAccount::findOrFail($rental->agreement->vendor_account_id);
                if (! $vendorAccount) {
                    throw new Exception("No vendor Account found with ID : {$rental->agreement->vendor_account_id}");
                }

                $jvData = [
                    'date' => now()->format('Y-m-d'),
                    'refrence_number' => $rev->code,
                    'type' => 'JOURNAL_VOUCHER',
                    'description' => 'General Rental Expense Journal Voucher',
                    'accounts' => [
                        // Rental Expense Account
                        [
                            'account_id' => $expenseAccount->id,
                            'credit_amount' => null,
                            'debit_amount' => $rental->installment_amount,
                            'type' => 'DEBIT',
                        ],
                        // Agreement Vendor Account
                        [
                            'account_id' => $vendorAccount->id,
                            'credit_amount' => $rental->installment_amount,
                            'debit_amount' => null,
                            'type' => 'CREDIT',
                        ],
                    ],
                ];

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

                $rental->update([
                    'rental_expense_voucher_id' => $rev->id,
                    'journal_voucher_id' => $jv->id,
                    'status' => 'POSTED',
                ]);
            }
            DB::commit();

            return [
                'success' => true,
                'data' => $rev,
                'message' => 'General Rental expense Journam voucher saved successfuly.',
            ];
        } catch (Exception $ex) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => $ex->getMessage().' at line '.$ex->getLine(),
            ];
        }
    }

    public function find($period)
    {
        //
    }

    public function update(array $data)
    {
        //
    }

    public function delete($id)
    {
        //
    }
}
