<?php

namespace App\Repositories\Interfaces;

interface EmployeeEducationRepositoryInterface
{
    public function all($itemsPerPage, $search, $employee_id);
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
