<?php

namespace App\Repositories;

use App\Models\Role;
use App\Models\Module;
use App\Models\RolePermission;
use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\RoleRepositoryInterface;

class RoleRepository implements RoleRepositoryInterface
{
    protected $model;

    public function __construct(Role $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->latest()->paginate(10);
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function getModules()
    {
        return Module::with('permissions')->get();
    }

    public function getModulesForUpdate($id){
        $data['role'] = Role::find($id);
        $data['modules'] = Module::with(['permissions' => function ($query) use ($id) {
            $query->withCount(['rolePermission as is_active' => function ($query) use ($id) {
                $query->where('role_id', $id);
            }]);
        }])->get();
        return $data;
        
    }
    
    public function create(array $data)
    {
        try {
            DB::beginTransaction();
            $role = $this->model->create([
                'name' => $data['name'],
            ]);

            $permissions = collect($data['permissions'])->map(function ($permission) use ($role) {
                return [
                    'role_id' => $role->id,
                    'permission_id' => $permission
                ];
            })->toArray();

            RolePermission::insert($permissions);
            DB::commit();
            return $role;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function update($id, array $data)
    {
        try {
            DB::beginTransaction();
            $role = $this->model->findOrFail($id);
            $role->update([
                'name' => $data['name'],
            ]);

            RolePermission::where('role_id', $id)->delete();

            $permissions = collect($data['permissions'])->map(function ($permission) use ($role) {
                return [
                    'role_id' => $role->id,
                    'permission_id' => $permission
                ];
            })->toArray();

            RolePermission::insert($permissions);
            DB::commit();
            return $role;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
        $model = $this->model->findOrFail($id);
        $model->update($data);
        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }
}
