<?php

namespace App\Repositories;

use App\Models\Role;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Hash;

class UserRepository implements UserRepositoryInterface
{
    protected $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        return $this->model
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })->with('roles', 'company')->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        $role = Role::find($data['role_id']);
        $user = $this->model->create($data);
        $user->assignRole($role->name);

        return $user;
    }

    public function update($id, array $data)
    {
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

    public function updateAccount(User $user, array $data)
    {
        $user->update([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'],
        ]);

        return $user;
    }

    public function updateAvatar(User $user, array $data)
    {
        if (! empty(request()->attachment)) {
            $uploader = new Base64FileUploader;
            $file = $uploader->upload(request()->attachment, 'user-avatars');

            $user->attachment()->create([
                'name' => $file['name'],
                'url' => $file['url'],
            ]);
        }
    }

    public function updatePassword(User $user, array $data)
    {
        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        return $user;
    }
}
