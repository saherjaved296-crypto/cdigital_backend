<?php

namespace App\Repositories\Interfaces;

interface DemographyRepositoryInterface
{
    public function all($type, $itemsPerPage, $search);
    public function find($type, $id);
    public function create($type, array $data);
    public function update($type, $id, array $data);
    public function delete($type, $id);
    public function getType($type,$id=null);
}
