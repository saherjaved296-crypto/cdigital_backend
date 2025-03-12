<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\RoleRequest;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    protected $roleRepository;

    public function __construct(RoleRepositoryInterface $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }

    public function index()
    {
        $roles = $this->roleRepository->all();
        return ResponseHelper::success($roles);
    }

    public function show($id)
    {
        $role = $this->roleRepository->find($id);
        return ResponseHelper::success($role);
    }

    public function create(){
        $modules = $this->roleRepository->getModules();

        return ResponseHelper::success($modules);
    }
    public function edit($id){
        $modules = $this->roleRepository->getModulesForUpdate($id);

        return ResponseHelper::success($modules);
    }

    public function store(RoleRequest $request)
    {
        $role = $this->roleRepository->create($request->all());
        return ResponseHelper::success($role,201);
    }

    public function update(RoleRequest $request, $id)
    {
        $role = $this->roleRepository->update($id, $request->all());
        return ResponseHelper::success($role);
    }

    public function destroy($id)
    {
        // return $id;
        $this->roleRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
