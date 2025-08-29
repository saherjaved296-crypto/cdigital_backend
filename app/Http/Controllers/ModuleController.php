<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use App\Http\Requests\ModuleRequest;
use App\Repositories\Interfaces\ModuleRepositoryInterface;

class ModuleController extends Controller
{
    protected $moduleRepository;

    public function __construct(ModuleRepositoryInterface $moduleRepository)
    {
        $this->moduleRepository = $moduleRepository;
    }

    public function index()
    {
        $modules = $this->moduleRepository->all();
        return ResponseHelper::success($modules);
    }

    public function show($id)
    {
        $module = $this->moduleRepository->find($id);
        return ResponseHelper::success($module);
    }

    public function store(ModuleRequest $request)
    {
        $module = $this->moduleRepository->create($request->all());
        return ResponseHelper::success($module,201);
    }

    public function update(ModuleRequest $request, $id)
    {
        $module = $this->moduleRepository->update($id, $request->all());
        
        if (!$module) {
            return ResponseHelper::error('Module not found', 404);
        }
        
        return ResponseHelper::success($module);
    }

    public function destroy($id)
    {
        $this->moduleRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
