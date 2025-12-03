<?php

namespace App\Repositories;

use App\Models\Role;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Services\Base64FileUploader;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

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
        try {
            DB::beginTransaction();
            $user->update([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'phone' => $data['phone'],
            ]);

            $base64 = request()->avatarImg;
            $base64 = trim($base64);

            if (! empty($base64)) {
                $uploader = new Base64FileUploader;
                $file = $uploader->upload($base64, 'user-avatars');

                // Check if attachment exists
                if ($user->attachment) {
                    Storage::disk('public')->delete($user->attachment->name);

                    // update existing attachment
                    $user->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    // create new attachment
                    $user->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }
            DB::commit();

            return $user;
        } catch (Exception $ex) {
            DB::rollBack();

            throw $ex;
        }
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
