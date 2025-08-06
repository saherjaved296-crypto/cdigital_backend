<?php

namespace App\Repositories;

use App\Models\CbrReports;
use App\Models\OtherBankReceipt;
use App\Models\CustomerBankReceipt;
use App\Repositories\Interfaces\CbrReportsRepositoryInterface;

class CbrReportsRepository implements CbrReportsRepositoryInterface
{
    protected $model;

    public function __construct(CustomerBankReceipt $model)
    {
        $this->model = $model;
    }

    public function cbrBatchPrinting(array $data)
    {
        return $this->model
            ->whereBetween('id', [$data['from_cbr_id'], $data['to_cbr_id']])
            ->with([
                'customerBankReceiptItems.sale',
                'customerBankReceiptItems.chartOfAccount',
                'customerBankReceiptTaxes.taxAccount.accountCategories',
                'saleCustomerBankReceipts.saleCustomerBankReceiptTaxes.tax',
                'saleCustomerBankReceipts.saleInvoice',
                'totalSaleTaxes.tax.companyTaxAccount',
                'bankChartOfAccount',
                'customer.chartOfAccount',
                'attachment',
                'createdBy',
                'approvedBy'
            ])
            ->get();
    }

    public function obrBatchPrinting(array $data)
    {
        return OtherBankReceipt::whereBetween('id', [$data['from_obr_id'], $data['to_obr_id']])
            ->with([
                'otherBankReceiptItems.account',
                'bankAccount',
                'createdBy',
                'approvedBy'
            ])
            ->get();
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
