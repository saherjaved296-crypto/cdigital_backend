<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\DebtorAgingInterface;

class DebtorAgingReportController extends Controller
{

    protected $debtorAgingRepository;

    public function __construct(DebtorAgingInterface $debtorAgingRepository)
    {
        $this->debtorAgingRepository = $debtorAgingRepository;
    }

    public function getDebtorAgingSummary(Request $request){
        $data = $this->debtorAgingRepository->summary($request->all());
        return ResponseHelper::success($data, 200);
    }

    public function getDebtorAgingDetails(Request $request){
        $data = $this->debtorAgingRepository->details($request->all());
        return ResponseHelper::success($data, 200);
    }

}
