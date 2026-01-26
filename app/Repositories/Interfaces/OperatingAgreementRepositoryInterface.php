<?php

namespace App\Repositories\Interfaces;

interface OperatingAgreementRepositoryInterface
{
    public function all();

    public function find($id);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);

    public function getDropdownData($newCode = false);

    public function prepareAgreementSchedule($data);

    public function postAgreement($id);

    public function unpostAgreement($id);
}
