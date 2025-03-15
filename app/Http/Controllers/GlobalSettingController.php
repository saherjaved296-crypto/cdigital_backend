<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\GlobalSettingRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class GlobalSettingController extends Controller
{
    protected $globalSettingRepository;

    public function __construct(GlobalSettingRepositoryInterface $globalSettingRepository)
    {
        $this->globalSettingRepository = $globalSettingRepository;
    }

    public function index()
    {
        $globalSettings = $this->globalSettingRepository->all();
        return ResponseHelper::success($globalSettings);
    }

    public function show($id)
    {
        $globalSetting = $this->globalSettingRepository->find($id);
        return ResponseHelper::success($globalSetting);
    }

    public function store(Request $request)
    {
        $globalSetting = $this->globalSettingRepository->create($request->all());
        return ResponseHelper::success($globalSetting,201);
    }

    public function update(Request $request, $id)
    {
        $globalSetting = $this->globalSettingRepository->update($id, $request->all());
        return ResponseHelper::success($globalSetting);
    }

    public function destroy($id)
    {
        $this->globalSettingRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
