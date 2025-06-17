<?php

namespace App\Repositories\Interfaces;

interface PvReportsRepositoryInterface
{
    public function pvBatchPrinting(array $data);
    public function accountPayableAgingSummery(array $data);
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
