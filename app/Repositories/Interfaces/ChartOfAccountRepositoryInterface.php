<?php

namespace App\Repositories\Interfaces;

interface ChartOfAccountRepositoryInterface
{
    public function all();

    public function find($id);

    public function getParent();

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);

    public function getChartOfAccounts($accont_type = null);

    public function getChartOfAccountAmount($accont_type = null);

    public function getChartOfAccountForEdit($id, $accont_type = null);

    public function getBanks();

    public function getSingleAccount();

    public function getChartOfAccountsGenral();

    public function copyChartOfAccount($data);

    public function getChartOfAccountByCategoryName($name);
}
