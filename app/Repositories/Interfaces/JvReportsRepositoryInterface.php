<?php

namespace App\Repositories\Interfaces;

interface JvReportsRepositoryInterface
{
    public function jvBatchPrinting(array $data);
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
