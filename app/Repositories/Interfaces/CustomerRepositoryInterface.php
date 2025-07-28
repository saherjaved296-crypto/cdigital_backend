<?php

namespace App\Repositories\Interfaces;

interface CustomerRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getCustomers();
    public function getNewCustomers();
    public function getNewVendors();

}
