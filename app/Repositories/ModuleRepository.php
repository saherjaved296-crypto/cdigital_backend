<?php

namespace App\Repositories;

use App\Models\Module;
use App\Models\Permission;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use App\Repositories\Interfaces\ModuleRepositoryInterface;

class ModuleRepository implements ModuleRepositoryInterface
{
    protected $model;

    public function __construct(Module $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->all();
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        try {
            $module = $this->model->create([
                "name"=> $data["name"],
                'slug' => Str::slug($data['name']),
            ]);

            $permissions = ['read', 'write', 'edit', 'delete', 'approve', 'download', 'all'];

            $permission_array = [];

            foreach ($permissions as $permission) {
                array_push($permission_array, [
                    'name' => $permission."-".$module->slug,
                    'module_id' => $module->id,
                    'guard_name' => 'web',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }

            Permission::insert($permission_array);

            return $module; // ✅ must return
        } catch (\Throwable $th) {
            throw $th;
        }
        
    }

   public function update($id, array $data)
    {
        $model = $this->model->find($id);
        
        if (!$model) {
            return null;
        }
        
        $model->update([
            "name" => $data["name"],
            'slug' => Str::slug($data['name']),
        ]);

        $permissionArray = ['read', 'write', 'edit', 'delete', 'approve', 'download', 'all'];


        $permissions = Permission::where('module_id', $id)->get();
        foreach ($permissions as $key => $permission) {
            $permission->update([
                'name' => $permissionArray[$key]."-".$model->slug, 
                'updated_at' => now(),
            ]);
        }
        
        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }
}
