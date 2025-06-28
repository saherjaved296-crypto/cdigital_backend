<?php

namespace App\Repositories\Interfaces;

interface PettyCashRepositoryInterface
{
    public function all($itemsPerPage, $search = '');
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function postPettyCash($id, array $data);
    public function getPettyCahes();
}
