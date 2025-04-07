<?php

namespace App\Repositories;

use App\Models\TaxPayment;
use App\Models\VendorBankPayment;
use App\Repositories\Interfaces\TaxPaymentRepositoryInterface;

class TaxPaymentRepository implements TaxPaymentRepositoryInterface
{
    protected $model;

    public function __construct(TaxPayment $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->all();
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }
    public function getVendorBankPayments(){
        return $query = VendorBankPayment::with('chartOfAccount.customerAndVendors')->get();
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
