<?php

namespace App\Repositories\Interfaces;

interface PaymentReportsRepositoryInterface
{
    public function payment_report_bank_wise(array $data);
    public function payment_report_supplier_wise(array $data);
    public function paymentJournals($modelType,array $data);
    public function obpBatchPrinting(array $data);
    public function vbpBatchPrinting(array $data);
    public function vdnBatchPrinting(array $data);
    public function crvBatchPrinting(array $data);
    public function tpvBatchPrinting(array $data);
    public function btvBatchPrinting(array $data);
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
