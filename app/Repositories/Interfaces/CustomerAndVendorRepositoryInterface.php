<?php

namespace App\Repositories\Interfaces;

interface CustomerAndVendorRepositoryInterface
{
    public function all($type);
    public function find($type,$id);
    public function create($type,array $data);
    public function update($type,$id, array $data);
    public function delete($type,$id);
    public function getCustomerVendor($type);
    public function getTaxes();
}
