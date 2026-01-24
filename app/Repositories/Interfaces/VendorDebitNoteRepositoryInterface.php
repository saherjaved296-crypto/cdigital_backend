<?php

namespace App\Repositories\Interfaces;

interface VendorDebitNoteRepositoryInterface
{
    public function all();

    public function find($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);

    public function postVendorDebitNote($id);

    public function unpostVendorDebitNote($id);

    public function getVendorDebitNotes();
}
