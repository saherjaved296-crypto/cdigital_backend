<?php

namespace App\Repositories;

use App\Models\AccountCategory;
use App\Models\ChartOfAccount;
use App\Models\Company;
use App\Models\CustomerAndVendor;
use App\Repositories\Interfaces\ChartOfAccountRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChartOfAccountRepository implements ChartOfAccountRepositoryInterface
{
    protected $model;

    public function __construct(ChartOfAccount $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->CompanyFilter()->orderBy('account_number')->get();
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function getParent()
    {
        return $this->model->CompanyFilter()->where('type', 'GROUP')->orderBy('account_number', 'ASC')->get();
    }

    public function create(array $data)
    {
        $company = Company::where('id', Auth::user()->company_id)->first();
        $response = $this->generateAccountNumber($company, $data);

        DB::beginTransaction();

        try {
            $chartOfAccount = $this->model->create([
                'company_id' => Auth::user()->company_id,
                'account_category_id' => $data['account_category_id'],
                'parent_id' => $data['parent_id'],
                'account_type' => $data['account_type'],
                'account_nature' => $data['account_nature'],
                'type' => $data['type'],
                'name' => $data['name'],
                'account_number' => $response['account_number'],
                'level' => $response['level'],
                'number' => $response['number'],
                'extention' => $data['extention'] ?? false,
                'active' => $data['active'] ?? true,
                'allow_negative_balance' => $data['allow_negative_balance'] ?? false,
                'credit_days' => $data['credit_days'] ?? 0,
                'credit_limit' => $data['credit_limit'] ?? 0,
                'rate' => $data['rate'] ?? 0,
                'created_by_id' => Auth::user()->id,
            ]);

            // Update Customer Account
            if (isset($data['customer_id']) && ! empty($data['customer_id'])) {
                CustomerAndVendor::where('id', $data['customer_id'])->update([
                    'chart_of_account_id' => $chartOfAccount->id,
                ]);
            }

            // Update Vendor Account
            if (isset($data['vendor_id']) && ! empty($data['vendor_id'])) {
                CustomerAndVendor::where('id', $data['vendor_id'])->update([
                    'chart_of_account_id' => $chartOfAccount->id,
                ]);
            }

            DB::commit();

            return $chartOfAccount;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $chartOfAccount = $this->model->findOrFail($id);
        DB::beginTransaction();

        try {
            $chartOfAccount->update([
                'company_id' => Auth::user()->company_id,
                'parent_id' => $data['parent_id'],
                'account_category_id' => $data['account_category_id'],
                'account_type' => $data['account_type'],
                'account_nature' => $data['account_nature'],
                'type' => $data['type'],
                'name' => $data['name'],
                'extention' => $data['extention'] ?? false,
                'active' => $data['active'] ?? true,
                'allow_negative_balance' => $data['allow_negative_balance'] ?? false,
                'credit_days' => $data['credit_days'] ?? 0,
                'credit_limit' => $data['credit_limit'] ?? 0,
                'rate' => $data['rate'] ?? 0,
                'created_by_id' => Auth::user()->id,
            ]);

            // Update Customer Account
            if (isset($data['customer_id']) && ! empty($data['customer_id'])) {

                // Unlink previous customer with this chart_of_account_id
                CustomerAndVendor::where('chart_of_account_id', $id)->update([
                    'chart_of_account_id' => null,
                ]);

                // Now link customer
                CustomerAndVendor::where('id', $data['customer_id'])->update([
                    'chart_of_account_id' => $id,
                ]);
            }

            // Update Vendor Account
            if (isset($data['vendor_id']) && ! empty($data['vendor_id'])) {

                // Unlink previous vendor with this chart_of_account_id
                CustomerAndVendor::where('chart_of_account_id', $id)->update([
                    'chart_of_account_id' => null,
                ]);

                // Now link vendor
                CustomerAndVendor::where('id', $data['vendor_id'])->update([
                    'chart_of_account_id' => $id,
                ]);
            }

            DB::commit();

            return $chartOfAccount;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();

        return $model;
    }

    private function generateAccountNumber(Company $company, $data)
    {
        $parentAccount = ChartOfAccount::where('id', $data['parent_id'])->first();
        if ($data['type'] == 'GROUP') {
            if (! $parentAccount) {
                $chartOfAccount = $this->model->where('company_id', $company->id)->where('level', 1)->orderBy('number', 'desc')->first();

                if (! $chartOfAccount) {
                    return [
                        'account_number' => $company->id.'1',
                        'number' => 1,
                        'level' => 1,
                    ];
                }
                $nextNumber = $chartOfAccount->number + 1;

                return [
                    'account_number' => $company->id.$nextNumber,
                    'number' => $nextNumber,
                    'level' => 1,
                ];
            }

            $chartOfAccount = $this->model->where('company_id', $company->id)->where(['parent_id' => $parentAccount->id])->orderBy('number', 'desc')->first();

            if (! $chartOfAccount) {
                return [
                    'account_number' => $parentAccount->account_number.'-01',
                    'number' => 1,
                    'level' => $parentAccount->level + 1,
                ];
            }

            $nextNumber = $chartOfAccount->number + 1;
            $leadingZeros = str_pad('', 2 - strlen($nextNumber), '0'); // Ensure 2 digits

            return [
                'account_number' => $parentAccount->account_number.'-'.$leadingZeros.$nextNumber,
                'number' => $nextNumber,
                'level' => $parentAccount->level + 1,
            ];
        }

        $chartOfAccount = $this->model->where('company_id', $company->id)->where(['parent_id' => $parentAccount->id])->orderBy('number', 'desc')->first();

        if (! $chartOfAccount) {
            return [
                'account_number' => $parentAccount->account_number.'-0001',
                'number' => 1,
                'level' => $parentAccount->level + 1,
            ];
        }

        $nextNumber = $chartOfAccount->number + 1;
        $leadingZeros = str_pad('', 4 - strlen($nextNumber), '0'); // Ensure 3 digits

        return [
            'account_number' => $parentAccount->account_number.'-'.$leadingZeros.$nextNumber,
            'number' => $nextNumber,
            'level' => $parentAccount->level + 1,
        ];
    }

    public function getChartOfAccounts($account_type = null)
    {
        $accounts = $this->model->CompanyFilter()->where('type', 'DETAIL')
            ->when($account_type, function ($query) use ($account_type) {
                $query->where('account_type', $account_type);
            })
            ->when(request()->has('nature'), function ($query) {
                $query->where('account_nature', request()->string('nature'));
            })
            ->when(request()->has('without_account_type'), function ($query) {
                if (request()->boolean('without_account_type')) {
                    $query->whereNot('account_type', request()->string('account_type'));
                }
            })
            ->when(request()->has('with_out_linkage'), function ($query) {
                if (request()->boolean('with_out_linkage')) {
                    $query->whereDoesntHave('customerAndVendors')
                        ->whereDoesntHave('companyTax')
                        ->whereDoesntHave('vendorTax')
                        ->whereDoesntHave('accountCategory');
                }
            })
            ->when(request()->has('with_account_id'), function ($query) {
                $query->orWhere('id', request()->string('with_account_id'));
            })
            ->when(request()->has('with_out_account_id'), function ($query) {
                $query->whereNot('id', request()->string('with_out_account_id'));
            })
            ->when(request()->has('with_parent'), function ($query) {
                $query->whereHas('parentAccount')->with('parentAccount');
            })
            ->get();
        if (request()->has('with_parent')) {
            return $accounts->pluck('parentAccount')->unique('id')->values();
        }

        return $accounts;

    }

    public function getChartOfAccountAmount($account_type = null)
    {
        $category = request()->string('account_category');
        $account_category = AccountCategory::where('name', $category)->first();
        $chartOfAccount = ChartOfAccount::where('account_category_id', $account_category->id)->first();
        $data = getAccountAmount($chartOfAccount->id);
        $data['petty_cash_account_id'] = $chartOfAccount->id;

        return $data;
    }

    public function getChartOfAccountForEdit($id, $account_type = null)
    {
        //    return ChartOfAccount::CompanyFilter()->where('type', 'DETAIL')
        //    ->whereDoesntHave('customerAndVendors')
        //    ->whereDoesntHave('categories')
        //    ->whereDoesntHave('accountCategories')
        //    ->orwhere(function ($query) use ($id) {
        //         $query->where('id', $id);
        //     })
        //    ->get();

        return $this->model->CompanyFilter()->where('type', 'DETAIL')
            ->when($account_type, function ($query) use ($account_type) {
                $query->where('account_type', $account_type);
            })
            ->when(request()->has('nature'), function ($query) {
                $query->where('account_nature', request()->string('nature'));
            })
            ->when(request()->has('without'), function ($query) {
                if (request()->boolean('without')) {
                    $query->whereNot('account_nature', request()->string('account_nature'));
                }
            })
            ->when(request()->has('with_out_linkage'), function ($query) {
                if (request()->boolean('with_out_linkage')) {
                    $query->whereDoesntHave('customerAndVendors')
                        ->whereDoesntHave('categories')
                        ->whereDoesntHave('accountCategories');
                }
            })
            ->when(request()->has('with_account_id'), function ($query) {
                $query->orWhere('id', request()->string('with_account_id'));
            })
            ->when(request()->has('with_out_account_id'), function ($query) {
                $query->whereNot('id', request()->string('with_out_account_id'));
            })
            ->orwhere(function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->get();
    }

    public function getBanks()
    {
        return $this->model->where('account_type', 'BANK_ACCOUNT')->get();
    }

    public function getSingleAccount()
    {
        return $this->model->when(request()->has('category_name'), function ($query) {
            $query->whereHas('accountCategory', function ($query) {
                return $query->where('name', request()->input('category_name'));
            });
        })->first();
    }

    public function getChartOfAccountsGenral()
    {
        return $this->model->where('company_id', request()->company_id)->where('type', 'GROUP')->orderBy('account_number', 'ASC')->get();
    }

    public function copyChartOfAccount($data)
    {

        // Validate companies exist
        $sourceCompanyId = $data['transfer_from_company_id'];
        $targetCompanyId = $data['transfer_to_company_id'];

        $sourceCompany = Company::find($sourceCompanyId);
        $targetCompany = Company::find($targetCompanyId);

        if (! $sourceCompany) {
            return [
                'success' => false,
                'message' => "Source company with ID {$data['transfer_from_company_id']} not found.",
            ];
        }

        if (! $targetCompany) {
            return [
                'success' => false,
                'message' => "Target company with ID {$data['transfer_to_company_id']} not found.",
            ];
        }

        // Get source accounts
        $sourceAccounts = ChartOfAccount::where('company_id', $sourceCompanyId)
            ->where('type', 'GROUP')
            ->get();

        // return [

        //     'success' => false,
        //     'message' => $sourceAccounts,
        //     'data' => $sourceAccounts
        // ];

        if ($sourceAccounts->isEmpty()) {
            return [
                'success' => false,
                'message' => 'No chart of accounts found for source company.',
            ];
        }

        $targetAccounts = ChartOfAccount::where('company_id', $targetCompanyId)
            ->where('type', 'GROUP')
            ->get();

        if ($targetAccounts->isNotEmpty()) {
            return [
                'success' => false,
                'message' => 'Target company already has chart of accounts.',
            ];
        }

        try {
            DB::beginTransaction();
            foreach ($sourceAccounts as $sourceAccount) {
                $newAccountCode = $this->convertAccountCode($sourceAccount->account_number, $sourceCompanyId, $targetCompanyId);

                // Check if account with new code already exists
                $existingAccount = ChartOfAccount::where('company_id', $targetCompanyId)
                    ->where('account_number', $newAccountCode)
                    ->first();

                if ($existingAccount) {
                    // Update existing account
                    $updateData = $this->prepareAccountData($sourceAccount, $targetCompanyId, $newAccountCode);

                    $existingAccount->update($updateData);
                }
                $newAccountData = $this->prepareAccountData($sourceAccount, $targetCompanyId, $newAccountCode);
                ChartOfAccount::create($newAccountData);
            }

            DB::commit();

            return [
                'success' => true,
                'message' => 'Data Copy completed.',
            ];

        } catch (\Exception $e) {

            DB::rollBack();

            return [
                'success' => false,
                'message' => 'Migration failed: '.$e->getMessage(),
            ];
        }

    }

    protected function prepareAccountData(ChartOfAccount $sourceAccount, $targetCompanyId, $newAccountCode): array
    {
        return [
            'company_id' => $targetCompanyId,
            'parent_id' => $this->getNewParentId($sourceAccount, $targetCompanyId),
            'account_category_id' => $sourceAccount->account_category_id,
            'account_type' => $sourceAccount->account_type,
            'account_nature' => $sourceAccount->account_nature,
            'type' => $sourceAccount->type,
            'name' => $sourceAccount->name,
            'account_number' => $newAccountCode,
            'level' => $sourceAccount->level,
            'number' => $sourceAccount->number,
            'extention' => $sourceAccount->extention,
            'active' => $sourceAccount->active,
            'allow_negative_balance' => $sourceAccount->allow_negative_balance,
            'credit_days' => $sourceAccount->credit_days,
            'credit_limit' => $sourceAccount->credit_limit,
            'rate' => $sourceAccount->rate,
            'created_by_id' => 1,
            'updated_by_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    protected function getNewParentId(ChartOfAccount $sourceAccount, $targetCompanyId): ?int
    {
        if (! $sourceAccount->parent_id) {
            return null;
        }

        $sourceParent = ChartOfAccount::find($sourceAccount->parent_id);
        if (! $sourceParent) {
            return null;
        }

        // Convert parent account code to target company format
        $newParentCode = $this->convertAccountCode(
            $sourceParent->account_number,
            $sourceParent->company_id,
            $targetCompanyId
        );

        $newParent = ChartOfAccount::where('company_id', $targetCompanyId)
            ->where('account_number', $newParentCode)
            ->first();

        return $newParent ? $newParent->id : null;
    }

    protected function convertAccountCode(string $originalCode, int $sourceCompanyId, int $targetCompanyId): string
    {
        // Extract the first character (company ID digit)
        $firstChar = substr($originalCode, 0, 1);

        // Check if the first character matches the source company ID
        if ($firstChar === (string) $sourceCompanyId) {
            // Replace first digit with target company ID
            return (string) $targetCompanyId.substr($originalCode, 1);
        }

        // If first digit doesn't match source company ID, prepend target company ID
        return (string) $targetCompanyId.$originalCode;
    }

    public function getChartOfAccountByCategoryName($categryName)
    {
        $account = ChartOfAccount::whereHas('accountCategory', function ($query) use ($categryName) {
            $query->whereName($categryName);
        })->first();

        return [
            'data' => $account,
            'message' => '',
            'success' => true,
        ];
    }
}
