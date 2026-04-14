<?php

namespace App\Http\Controllers\Dashboard;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\OrderTypeWiseReportRepositoryInterface;

class OrderTypeWiseReportController extends Controller
{
    protected $repository;

    public function __construct(OrderTypeWiseReportRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function index(Request $request)
    {
        $data = $this->repository->all($request->all());

        return ResponseHelper::success($data);
    }
}