<?php

namespace App\Repositories\Interfaces;

interface RoleRepositoryInterface
{
    public function all();
    public function find($id);

    public function getModules();
   
    public function getModulesForUpdate($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
