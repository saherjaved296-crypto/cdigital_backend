<?php

namespace App\Repositories\Interfaces;

interface ItemRepositoryInterface
{
    public function all($data);

    public function find($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);
}
