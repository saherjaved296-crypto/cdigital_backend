<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\RentalBankPaymentVoucherRepositoryInterface;
use Illuminate\Http\Request;

class RentalBankPaymentVoucherController extends Controller
{
    protected $rentalBankPaymentVoucherRepository;

    public function __construct(RentalBankPaymentVoucherRepositoryInterface $rentalBankPaymentVoucherRepository)
    {
        $this->rentalBankPaymentVoucherRepository = $rentalBankPaymentVoucherRepository;
    }

    public function getNextCode()
    {
        $rentalBankPaymentVouchers = $this->rentalBankPaymentVoucherRepository->getNextCode();

        return ResponseHelper::success($rentalBankPaymentVouchers);
    }

    public function getVendorExpensedPayments($vendor_id)
    {
        $result = $this->rentalBankPaymentVoucherRepository->getVendorExpensedPayments($vendor_id);

        return $this->respond($result, 201);
    }

    public function index()
    {
        $result = $this->rentalBankPaymentVoucherRepository->all();

        return $this->respond($result, 201);
    }

    public function show($id)
    {
        $result = $this->rentalBankPaymentVoucherRepository->find($id);

        return $this->respond($result, 201);
    }

    public function store(Request $request)
    {
        $result = $this->rentalBankPaymentVoucherRepository->create($request->all());

        return $this->respond($result, 201);
    }

    public function update(Request $request, $id)
    {
        $result = $this->rentalBankPaymentVoucherRepository->update($id, $request->all());

        return $this->respond($result, 201);
    }

    public function postVoucher($id)
    {
        $result = $this->rentalBankPaymentVoucherRepository->postVoucher($id);

        return $this->respond($result, 201);
    }

    public function unpostVoucher($id)
    {
        $result = $this->rentalBankPaymentVoucherRepository->unpostVoucher($id);

        return $this->respond($result, 201);
    }

    public function getJvAcccounts()
    {
        return $this->rentalBankPaymentVoucherRepository->getJvAccounts();
    }

    public function destroy($id)
    {
        $result = $this->rentalBankPaymentVoucherRepository->delete($id);

        return $this->respond($result, 201);
    }
}
