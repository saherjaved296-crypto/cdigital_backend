<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\CustomerRefundVoucherRepositoryInterface;
use Illuminate\Http\Request;

class CustomerRefundVoucherController extends Controller
{
    protected $customerRefundVoucherRepository;

    public function __construct(CustomerRefundVoucherRepositoryInterface $customerRefundVoucherRepository)
    {
        $this->customerRefundVoucherRepository = $customerRefundVoucherRepository;
    }

    public function index()
    {
        $customerRefundVouchers = $this->customerRefundVoucherRepository->all();

        return ResponseHelper::success($customerRefundVouchers);
    }

    public function show($id)
    {
        $customerRefundVoucher = $this->customerRefundVoucherRepository->find($id);

        if ($customerRefundVoucher['success'] == true) {
            return ResponseHelper::success($customerRefundVoucher['data'], 200);
        }

        return ResponseHelper::error($customerRefundVoucher['message'], 400);
    }

    public function store(Request $request)
    {
        $response = $this->customerRefundVoucherRepository->create($request->all());
        if ($response['success'] == false) {
            return ResponseHelper::error($response['message'], 400);
        }

        return ResponseHelper::success($response['customerRefundVoucher'], 201);
    }

    public function update(Request $request, $id)
    {
        $customerRefundVoucher = $this->customerRefundVoucherRepository->update($id, $request->all());

        return ResponseHelper::success($customerRefundVoucher);
    }

    public function destroy($id)
    {
        $this->customerRefundVoucherRepository->delete($id);

        return ResponseHelper::success(null);
    }

    public function getCustomerBankReceipts($id)
    {
        $vouchers = $this->customerRefundVoucherRepository->getCustomerBankReceipts($id);

        return ResponseHelper::success($vouchers);
    }

    public function postCustomerRefundVoucher($id)
    {
        $response = $this->customerRefundVoucherRepository->postCustomerRefundVoucher($id);
        if ($response['success'] == true) {
            return ResponseHelper::success($response['customerRefundVoucher'], 200);
        }

        return ResponseHelper::error($response['message'], 400);
    }

    public function getCustomerRefundVouchers()
    {
        $customerRefundVouchers = $this->customerRefundVoucherRepository->getCustomerRefundVouchers();
        if ($customerRefundVouchers['success'] == true) {
            return ResponseHelper::success($customerRefundVouchers['data'], 200);
        }

        return ResponseHelper::error($customerRefundVouchers['message'], 400);
    }

    public function getCustomerRefundVoucherJournal(Request $request)
    {
        $customerRefundVouchers = $this->customerRefundVoucherRepository->getCustomerRefundVoucherJournal($request->all());
        if ($customerRefundVouchers['success'] == true) {
            return ResponseHelper::success($customerRefundVouchers['data'], 200);
        }

        return ResponseHelper::error($customerRefundVouchers['message'], 400);
    }
}
