<?php

namespace App\Repositories\Interfaces;

interface PvReportsRepositoryInterface
{
    public function pvBatchPrinting(array $data);
    public function purchase_voucher_journal(array $data);
    public function accountPayableAgingSummery(array $data);
    public function accountPayableAgingDetail(array $data);
    public function accountPayableOverCreditLimit(array $data);
    public function accountPayableOverDueInvoices(array $data);
   
}