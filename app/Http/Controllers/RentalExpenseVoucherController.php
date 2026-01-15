<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\RentalExpenseVoucherRepositoryInterface;
use Illuminate\Http\Request;

class RentalExpenseVoucherController extends Controller
{
    protected $rentalExpenseVoucherRepository;

    public function __construct(RentalExpenseVoucherRepositoryInterface $rentalExpenseVoucherRepository)
    {
        $this->rentalExpenseVoucherRepository = $rentalExpenseVoucherRepository;
    }

    public function index()
    {
        $rentalExpenseVouchers = $this->rentalExpenseVoucherRepository->all();

        return ResponseHelper::success($rentalExpenseVouchers);
    }

    public function show($id)
    {
        $rentalExpenseVoucher = $this->rentalExpenseVoucherRepository->find($id);

        return ResponseHelper::success($rentalExpenseVoucher);
    }

    public function getDueInstallments()
    {
        $period = request()->get('period');
        $rentalExpenseVoucher = $this->rentalExpenseVoucherRepository->getDueInstallments($period);

        return ResponseHelper::success($rentalExpenseVoucher);
    }

    public function store(Request $request)
    {
        $result = $this->rentalExpenseVoucherRepository->create($request->all());

        if ($result['success']) {
            return ResponseHelper::success($result['data'], 201, $result['message']);
        }

        return ResponseHelper::error($result['message'], 501);
    }

    public function update(Request $request, $id)
    {
        $rentalExpenseVoucher = $this->rentalExpenseVoucherRepository->update($id, $request->all());

        return ResponseHelper::success($rentalExpenseVoucher);
    }

    public function destroy($id)
    {
        $this->rentalExpenseVoucherRepository->delete($id);

        return ResponseHelper::success(null);
    }
}
