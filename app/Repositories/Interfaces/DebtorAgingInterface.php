<?php

namespace App\Repositories\Interfaces;

interface DebtorAgingInterface
{
    public function summary(array $data);
    public function details(array $data);
}
