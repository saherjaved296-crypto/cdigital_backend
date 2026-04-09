<?php

namespace App\Repositories\Interfaces;

interface PayrollRepositoryInterface
{
    public function all();

    public function find($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);

    public function calculatePayroll();

    public function post($id);

    public function unpost($id);

    public function reject($id, $reason);

    public function payslips(array $data);
}
