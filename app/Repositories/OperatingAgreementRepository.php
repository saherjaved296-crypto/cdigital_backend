<?php

namespace App\Repositories;

use App\Models\AccountCategory;
use App\Models\ChartOfAccount;
use App\Models\OperatingAgreement;
use App\Repositories\Interfaces\OperatingAgreementRepositoryInterface;
use Carbon\Carbon;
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
        $firstMonthRentalAmount = round(($rentalAmount / $daysOfMonth) * ($daysOfMonth - $startDay + 1));

        $firstRentalDifference = $rentalAmount - $firstMonthRentalAmount;
        $progressiveTotal = 0;

        $rentals[] = [
            'installment_no' => $rentalNumber,
            'due_date' => $dateOfAgreement->addMonth($step - 1)->endOfMonth()->format('Y-m-d'),
            'period' => $dateOfAgreement->startOfMonth()->format('Y-m-d'),
            'total_agreement_amount' => $agreementAmount,
            'installment_amount' => $firstMonthRentalAmount,
            'status' => 'PENDING',
            'payment_type' => $type,
        ];

        $progressiveTotal = $firstMonthRentalAmount;
        for ($i = 2; $i <= $installments; $i++) {
            $rentals[] = [
                'installment_no' => ++$rentalNumber,
                'due_date' => $dateOfAgreement->addMonth($step)->endOfMonth()->format('Y-m-d'),
                'period' => $dateOfAgreement->startOfMonth()->format('Y-m-d'),
                'total_agreement_amount' => $agreementAmount - $progressiveTotal,
                'installment_amount' => $rentalAmount,
                'status' => 'PENDING',
                'payment_type' => $type,
            ];
            $progressiveTotal += $rentalAmount;
        }

        if ($firstRentalDifference > 0) {
            $rentals[] = [
                'installment_no' => ++$rentalNumber,
                'due_date' => $dateOfAgreement->addMonth($step)->endOfMonth()->format('Y-m-d'),
                'period' => $dateOfAgreement->startOfMonth()->format('Y-m-d'),
                'total_agreement_amount' => $agreementAmount - $progressiveTotal,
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
        return $this->model->all();
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $model->update($data);

        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();

        return $model;
    }
}
