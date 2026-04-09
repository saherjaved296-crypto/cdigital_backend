<?php

namespace App\Repositories\Interfaces;

interface EmployeeDetailRepositoryInterface
{
    public function all($itemsPerPage, $search, $employee_id);
    public function find($employee_id);
    public function create(array $data);
    public function update($employee_id, array $data);
    public function delete($id);
}
