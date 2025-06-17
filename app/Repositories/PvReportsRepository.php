<?php

namespace App\Repositories;

use App\Models\PurchaseVoucher;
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
