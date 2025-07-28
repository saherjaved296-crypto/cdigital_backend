<?php

namespace App\Repositories\Interfaces;

interface CustomerCreditNoteRepositoryInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function postCustomerCreditNote($id,array $data);
    public function getCreditNotes($customer_id = null);
}
