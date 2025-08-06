<?php

namespace App\Repositories\Interfaces;

interface CbrReportsRepositoryInterface
{
    public function cbrBatchPrinting(array $data);
    public function obrBatchPrinting(array $data);
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
