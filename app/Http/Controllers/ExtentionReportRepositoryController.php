<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\ExtentionReportRepositoryRepositoryInterface;
use Illuminate\Http\Request;

class ExtentionReportRepositoryController extends Controller
{
    protected $extentionReportRepositoryRepository;

    public function __construct(ExtentionReportRepositoryRepositoryInterface $extentionReportRepositoryRepository)
    {
        $this->extentionReportRepositoryRepository = $extentionReportRepositoryRepository;
    }

    public function index()
    {
        $extentionReportRepositorys = $this->extentionReportRepositoryRepository->all();
        return ResponseHelper::success($extentionReportRepositorys);
    }

    public function show($id)
    {
        $extentionReportRepository = $this->extentionReportRepositoryRepository->find($id);
        return ResponseHelper::success($extentionReportRepository);
    }

    public function store(Request $request)
    {
        $extentionReportRepository = $this->extentionReportRepositoryRepository->create($request->all());
        return ResponseHelper::success($extentionReportRepository,201);
    }

    public function update(Request $request, $id)
    {
        $extentionReportRepository = $this->extentionReportRepositoryRepository->update($id, $request->all());
        return ResponseHelper::success($extentionReportRepository);
    }

    public function destroy($id)
    {
        $this->extentionReportRepositoryRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
