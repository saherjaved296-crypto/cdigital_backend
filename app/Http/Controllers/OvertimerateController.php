<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\OvertimerateRepositoryInterface;
use Illuminate\Http\Request;

class OvertimerateController extends Controller
{
    protected $overtimerateRepository;

    public function __construct(OvertimerateRepositoryInterface $overtimerateRepository)
    {
        $this->overtimerateRepository = $overtimerateRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');
        $overtimerates = $this->overtimerateRepository->all($itemsPerPage, $search);
        return ResponseHelper::success($overtimerates);
    }

    public function show($id)
    {
        $overtimerate = $this->overtimerateRepository->find($id);
        return ResponseHelper::success($overtimerate);
    }

    public function store(Request $request)
    {
        $overtimerate = $this->overtimerateRepository->create($request->all());
        return ResponseHelper::success($overtimerate,201);
    }

    public function update(Request $request, $id)
    {
        $overtimerate = $this->overtimerateRepository->update($id, $request->all());
        return ResponseHelper::success($overtimerate);
    }

    public function destroy($id)
    {
        $this->overtimerateRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function getOvertimeRates()
    {
        $overtimerate = $this->overtimerateRepository->getOvertimeRates();
        return ResponseHelper::success($overtimerate);
    }
}
