<?php

namespace App\Repositories;

use App\Models\AccountCategory;
use App\Models\ChartOfAccount;
use App\Models\OperatingAgreement;
use App\Repositories\Interfaces\OperatingAgreementRepositoryInterface;
use Carbon\Carbon;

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
        $type = $data['paymentType'];
        $dateOfAgreement = Carbon::create($data['date']);
        $month = $dateOfAgreement->month;
        $startDay = $dateOfAgreement->day;
        $daysOfMonth = $dateOfAgreement->daysInMonth;
        $rentalAmount = round($agreementAmount / $installments, 2);
        $firstMonthRentalAmount = round(($rentalAmount / $daysOfMonth) * ($daysOfMonth - $startDay));
        $firstRentalDifference = 0;
        switch ($type) {
            case 'MONTHLY':
                $firstRentalDifference = $rentalAmount - $firstMonthRentalAmount;
                break;
            case 'QUARTELY':
                $firstRentalDifference = $rentalAmount - ($firstMonthRentalAmount + ($rentalAmount / 3) * 2);
            case 'SIX_MONTHLY':
                $firstRentalDifference = $rentalAmount - ($firstMonthRentalAmount + ($rentalAmount / 6) * 5);
            case 'YEARLY':
                $firstRentalDifference = $rentalAmount - ($firstMonthRentalAmount + ($rentalAmount / 12) * 11);
        }
        $rentals[] = [
            'installment_no' => 1,
            'due_date' => $dateOfAgreement->endOfMonth(),
            'period' => $dateOfAgreement->startOfMonth(),
            'total_agreement_amount' => $agreementAmount,
            'installment_amount' => $rentalAmount - $firstRentalDifference,
            'status' => 'PENDING',
            'payment_type' => $type,
        ];
        for ($i = 2; $i < $installments; $i++) {
            $rentals[] = [
                'installment_no' => 1,
                'due_date' => $dateOfAgreement->endOfMonth(),
                'period' => $dateOfAgreement->startOfMonth(),
                'total_agreement_amount' => $agreementAmount,
                'installment_amount' => $rentalAmount - $firstRentalDifference,
                'status' => 'PENDING',
                'payment_type' => $type,
            ];
        }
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
