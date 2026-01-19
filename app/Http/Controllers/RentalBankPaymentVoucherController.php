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

        if ($result['success']) {
            return ResponseHelper::success($result['data'], 201);
        }

        return ResponseHelper::error(null, 501, $result['message']);
    }

    public function index()
    {
        $result = $this->rentalBankPaymentVoucherRepository->all();

        if ($result['success']) {
            return ResponseHelper::success($result['data'], 201);
        }

        return ResponseHelper::error(null, 501, $result['message']);
    }

    public function show($id)
    {
        $result = $this->rentalBankPaymentVoucherRepository->find($id);

        if ($result['success']) {
            return ResponseHelper::success($result['data'], 201);
        }

        return ResponseHelper::error(null, 501, $result['message']);
    }

    public function store(Request $request)
    {
        $result = $this->rentalBankPaymentVoucherRepository->create($request->all());

        if ($result['success']) {
            return ResponseHelper::success($result['data'], 201);
        }

        return ResponseHelper::error(null, 501, $result['message']);
    }

    public function update(Request $request, $id)
    {
        $result = $this->rentalBankPaymentVoucherRepository->update($id, $request->all());

        if ($result['success']) {
            return ResponseHelper::success($result['data'], 201);
        }

        return ResponseHelper::error(null, 501, $result['message']);
    }

    public function postVoucher($id)
    {
        $result = $this->rentalBankPaymentVoucherRepository->postVoucher($id);

        if ($result['success']) {
            return ResponseHelper::success($result['data'], 201);
        }

        return ResponseHelper::error(null, 501, $result['message']);
    }

    public function unpostVoucher($id)
    {
        $result = $this->rentalBankPaymentVoucherRepository->unpostVoucher($id);

        if ($result['success']) {
            return ResponseHelper::success($result['data'], 201);
        }

        return ResponseHelper::error(null, 501, $result['message']);
    }

    public function getJvAcccounts()
    {
        return $this->rentalBankPaymentVoucherRepository->getJvAccounts();
    }

    public function destroy($id)
    {
        $result = $this->rentalBankPaymentVoucherRepository->delete($id);

        if ($result['success']) {
            return ResponseHelper::success($result['data'], 201);
        }

        return ResponseHelper::error(null, 501, $result['message']);
    }
}
