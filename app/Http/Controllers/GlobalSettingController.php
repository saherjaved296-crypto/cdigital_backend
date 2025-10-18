<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\Reason;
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
        return ResponseHelper::success($globalSetting, 201);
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

    public function reject(Request $request)
    {
        $modelClass = "App\\Models\\{$request->model_name}";

        if (!class_exists($modelClass)) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        $modelInstance = $modelClass::find($request->record_id);

        if (!$modelInstance) {
            return response()->json(['error' => 'Record not found'], 404);
        }

        $modelInstance->update([
            'status' => 'REJECTED',
            'updated_by_id' => Auth::id(),
        ]);

        $modelInstance->reason()->create([
            'reason' => $request->description,
        ]);

        return response()->json(['success' => true]);
    }

    public function getRecords(Request $request)
    {
        $response = $this->globalSettingRepository->getRecords($request->all());
        if ($response['success'] == true) {
            return ResponseHelper::success($response['data'], 200);
        }
        return ResponseHelper::error($response['message'], 400);
    }

    public function unpost(Request $request)
    {
        $data = [
            'model_name' => $request->query('model_name'),
            'record_id'  => $request->query('record_id'),
        ];

        $response = $this->globalSettingRepository->unpost($data);

        if ($response['success'] === true) {
            return ResponseHelper::success($response, 200);
        }

        return ResponseHelper::error($response['message'], 400);
    }
}
