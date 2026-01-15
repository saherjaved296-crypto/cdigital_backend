<?php

namespace App\Repositories;

use App\Models\AccountCategory;
use App\Models\ChartOfAccount;
use App\Models\OperatingAgreement;
use App\Models\OperatingAgreementInstallment;
use App\Repositories\Interfaces\OperatingAgreementRepositoryInterface;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OperatingAgreementRepository implements OperatingAgreementRepositoryInterface
{
    protected $model;

    public function __construct(OperatingAgreement $model)
    {
        $this->model = $model;
    }

    public function getDropdownData($newCode = false)
    {
        $code = generateCode('operating_agreements', 'OAGR')['code'];
        $accountCategories = AccountCategory::all()->map(function ($category) {
            return [
                'title' => $category->name,
                'value' => $category->id,
            ];
        });
        $vendorAccounts = ChartOfAccount::where(function ($query) {
            $query->where('type', 'DETAIL')->where('account_type', 'NORMAL_ACCOUNT');
        })->get()->map(function ($account) {
            return [
                'title' => $account->account_number.' | '.$account->name,
                'value' => $account->id,
            ];
        });
        $paymentTypes = [
            ['title' => 'Monthly', 'value' => 'MONTHLY'],
            ['title' => 'Quaterly', 'value' => 'QUATERLY'],
            ['title' => 'Six Monthly', 'value' => 'SIX_MONTHLY'],
            ['title' => 'Yearly', 'value' => 'YEARLY'],
        ];
        $agreementStatuses = [
            ['title' => 'Normal', 'value' => 'NORMAL'],
            ['title' => 'Rescheduled', 'value' => 'RESCHEDULED'],
            ['title' => 'Closed', 'value' => 'CLOSED'],
        ];

        return [
            'code' => $code,
            'accountCategories' => $accountCategories,
            'vendorAccounts' => $vendorAccounts,
            'paymentTypes' => $paymentTypes,
            'agreementStatuses' => $agreementStatuses,
        ];
    }

    public function prepareAgreementSchedule($data)
    {
        $rentals = [];
        $agreementAmount = $data['total_amount'];
        $installments = $data['installments'];
        $type = $data['payment_type'];
        $step = $this->rentalStep($type);

        $rentalNumber = 1;
        $dateOfAgreement = Carbon::create($data['date']);

        $startDay = $dateOfAgreement->day;
        $daysOfMonth = $dateOfAgreement->daysInMonth;
        $rentalAmount = round($agreementAmount / $installments, 2);

        $daysofFirstRental = $daysOfMonth - $startDay;
        $firstMonthRentalAmount = round(($rentalAmount / $daysOfMonth) * $daysofFirstRental);

        $firstRentalDifference = round($rentalAmount - $firstMonthRentalAmount, 2);
        $progressiveTotal = 0;

        $rentals[] = [
            'id' => null,
            'installment_no' => $rentalNumber,
            'days' => $daysofFirstRental,
            'due_date' => $dateOfAgreement->addMonth($step)->startOfMonth()->format('Y-m-d'),
            'period' => $dateOfAgreement->startOfMonth()->format('Y-m-d'),
            'total_agreement_amount' => $agreementAmount,
            'installment_amount' => $firstMonthRentalAmount,
            'status' => 'PENDING',
            'payment_type' => $type,
        ];

        $progressiveTotal = $firstMonthRentalAmount;
        for ($i = 2; $i <= $installments; $i++) {
            $rentals[] = [
                'id' => null,
                'installment_no' => ++$rentalNumber,
                'days' => $dateOfAgreement->daysInMonth,
                'due_date' => $dateOfAgreement->addMonth($step)->startOfMonth()->format('Y-m-d'),
                'period' => $dateOfAgreement->startOfMonth()->format('Y-m-d'),
                'total_agreement_amount' => round($agreementAmount - $progressiveTotal, 2),
                'installment_amount' => $rentalAmount,
                'status' => 'PENDING',
                'payment_type' => $type,
            ];
            $progressiveTotal += $rentalAmount;
        }

        if ($firstRentalDifference > 0) {
            $rentals[] = [
                'id' => null,
                'installment_no' => ++$rentalNumber,
                'days' => $daysOfMonth - $daysofFirstRental,
                'due_date' => $dateOfAgreement->addMonth($step)->startOfMonth()->format('Y-m-d'),
                'period' => $dateOfAgreement->startOfMonth()->format('Y-m-d'),
                'total_agreement_amount' => round($agreementAmount - $progressiveTotal, 2),
                'installment_amount' => $firstRentalDifference,
                'status' => 'PENDING',
                'payment_type' => $type,
            ];
            $progressiveTotal += $firstRentalDifference;
        }

        return [
            'success' => true,
            'data' => $rentals,
        ];
    }

    private function rentalStep($type)
    {
        $step = 1;
        switch ($type) {
            case 'MONTHLY':
                $step = 1;
                break;
            case 'QUATERLY':
                $step = 3;
                break;
            case 'SIX_MONTHLY':
                $step = 6;
                break;
            case 'YEARLY':
                $step = 12;
                break;
        }
        Log::info("type $type step $step");

        return $step;
    }

    public function all()
    {
        $status = request()->get('status', '');
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }
        $agreements = $this->model::CompanyFilter()
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })->with('reason')->latest()->paginate($row)
            ->appends(request()->query());

        return $agreements;
    }

    public function find($id)
    {
        $agreement = $this->model
            ->with([
                'rentals',
                'account_category:id,name',
                'vendor:id,account_number,name',
                'updatedBy',
                'createdBy',
                'reason',
            ])
            ->findOrFail($id);
        $agreement->mode = 'edit';

        return $agreement;
    }

    public function create(array $data)
    {
        try {
            $code = generateCode('operating_agreements', 'OAGR');
            DB::beginTransaction();
            $data['code'] = $code['code'];
            $data['number'] = $code['number'];
            $temp = Carbon::create($data['date']);
            $temp->addMonth($this->rentalStep($data['payment_type']) - 1);
            $data['date'] = $temp->format('Y-m-d');
            $data['first_installment_date'] = $temp->endOfMonth();
            $agreement = $this->model->create($data);
            foreach ($data['rentals'] as $rental) {
                $agreement->rentals()->create($rental);
            }

            DB::commit();

            return [
                'success' => true,
                'data' => $agreement,
                'message' => 'Agreement saved successfully',
            ];
        } catch (Exception $ex) {
            DB::rollBack();

            return [
                'success' => false,
                'data' => null,
                'message' => $ex->getMessage().' at line '.$ex->getLine(),
            ];
        }
    }

    public function update($id, array $data)
    {
        $agreement = $this->model->findOrFail($id);
        try {
            DB::beginTransaction();
            $data['date'] = Carbon::createFromFormat('d-m-Y', $data['date']);
            $data['first_installment_date'] = Carbon::createFromFormat('d-m-Y', $data['first_installment_date']);

            if ($agreement->schedule_version !== $data['schedule_version']) {
                $agreement->rentals()->delete();
                $data['agreement_status'] = 'RESCHEDULED';
            }
            $agreement->update($data);
            foreach ($data['rentals'] as $rental) {
                $rental['operating_agreement_id'] = $agreement->id;
                OperatingAgreementInstallment::updateOrCreate([
                    'id' => $rental['id'],
                    'installment_no' => $rental['installment_no'],
                ], $rental);
            }
            DB::commit();

            return [
                'success' => true,
                'data' => $agreement,
                'message' => 'Agreement updated successfully',
            ];

        } catch (Exception $ex) {
            DB::rollBack();

            return [
                'success' => false,
                'data' => null,
                'message' => $ex->getMessage().' at line '.$ex->getLine(),
            ];
        }

        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();

        return $model;
    }

    public function postAgreement($id)
    {
        try {
            $agreement = OperatingAgreement::findOrFail($id);
            if (! ($agreement->status === 'PENDING' || $agreement->status === 'REJECTED')) {
                return [
                    'success' => false,
                    'message' => 'Invalid status for Posting.',
                ];
            }
            $agreement->status = 'POSTED';
            $agreement->save();

            return [
                'success' => true,
                'data' => null,
                'message' => 'Status of agreement changed successfully.',
            ];
        } catch (Exception $ex) {
            return [
                'success' => false,
                'data' => null,
                'message' => $ex->getMessage().' at line '.$ex->getLine(),
            ];
        }
    }

    public function unpostAgreement($id)
    {
        try {
            $agreement = OperatingAgreement::findOrFail($id);
            if ($agreement->status !== 'POSTED') {
                return [
                    'success' => false,
                    'message' => 'Invalid status for unposting.',
                ];
            }
            $agreement->status = 'PENDING';
            $agreement->save();

            return [
                'success' => true,
                'data' => null,
                'message' => 'Status of agreement changed successfully.',
            ];
        } catch (Exception $ex) {
            return [
                'success' => false,
                'data' => null,
                'message' => $ex->getMessage().' at line '.$ex->getLine(),
            ];
        }
    }
}
