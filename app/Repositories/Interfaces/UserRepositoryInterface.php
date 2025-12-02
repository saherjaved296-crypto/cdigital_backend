<?php

namespace App\Repositories\Interfaces;

use App\Models\User;

interface UserRepositoryInterface
{
    public function all();

    public function find($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);

    public function updatePassword(User $user, array $data);

    public function updateAccount(User $user, array $data);

    public function updateAvatar(User $user, array $data);
}
