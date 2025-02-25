<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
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
        return response()->json($role);
    }

    public function store(Request $request)
    {
        $role = $this->roleRepository->create($request->all());
        return response()->json($role, 201);
    }

    public function update(Request $request, $id)
    {
        $role = $this->roleRepository->update($id, $request->all());
        return response()->json($role);
    }

    public function destroy($id)
    {
        $this->roleRepository->delete($id);
        return response()->json(null, 204);
    }
}
