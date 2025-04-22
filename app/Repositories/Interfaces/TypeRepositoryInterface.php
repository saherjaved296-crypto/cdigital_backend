<?php

namespace App\Repositories\Interfaces;

interface TypeRepositoryInterface
{
    public function all($type=null);
    public function getChildType($parent_type_name);
    public function getParentTypes();
//     public function parent();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
