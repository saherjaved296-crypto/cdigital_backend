<?php

namespace App\Repositories;

use App\Models\Company;
use App\Models\ChartOfAccount;
use App\Models\AccountCategory;
use App\Models\CustomerAndVendor;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\ChartOfAccountRepositoryInterface;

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
        return $this->model->CompanyFilter()->where('type',"GROUP")->orderBy('account_number','ASC')->get();
    }

    public function create(array $data)
    {
        $company = Company::where('id',Auth::user()->company_id)->first();
        $response = $this->generateAccountNumber($company,$data);
        
        DB::beginTransaction();
        
        try {
            $chartOfAccount = $this->model->create([
                'company_id' => Auth::user()->company_id,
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
            if (isset($data['customer_id']) && !empty($data['customer_id'])) {
                CustomerAndVendor::where('id', $data['customer_id'])->update([
                    'chart_of_account_id' => $chartOfAccount->id
                ]);
            }

            // Update Vendor Account
            if (isset($data['vendor_id']) && !empty($data['vendor_id'])) {
                CustomerAndVendor::where('id', $data['vendor_id'])->update([
                    'chart_of_account_id' => $chartOfAccount->id
                ]);
            }

            // Update Account Category Account
            if (isset($data['account_category_id']) && !empty($data['account_category_id'])) {
                AccountCategory::where('id', $data['account_category_id'])->update([
                    'chart_of_account_id' => $chartOfAccount->id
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
            if (isset($data['customer_id']) && !empty($data['customer_id'])) {

                // Unlink previous customer with this chart_of_account_id
                CustomerAndVendor::where('chart_of_account_id', $id)->update([
                    'chart_of_account_id' => null
                ]);

                // Now link customer
                CustomerAndVendor::where('id', $data['customer_id'])->update([
                    'chart_of_account_id' => $id
                ]);
            }

            // Update Vendor Account
            if (isset($data['vendor_id']) && !empty($data['vendor_id'])) {
                
                // Unlink previous vendor with this chart_of_account_id
                CustomerAndVendor::where('chart_of_account_id', $id)->update([
                    'chart_of_account_id' => null
                ]);

                // Now link vendor
                CustomerAndVendor::where('id', $data['vendor_id'])->update([
                    'chart_of_account_id' => $id
                ]);
            }

            // Update Account Category Account
            if (isset($data['account_category_id']) && !empty($data['account_category_id'])) {

                // Unlink previous category with this chart_of_account_id
                AccountCategory::where('chart_of_account_id', $id)->update([
                    'chart_of_account_id' => null
                ]);

                // Link category
                AccountCategory::where('id', $data['account_category_id'])->update([
                    'chart_of_account_id' => $id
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

    private function generateAccountNumber(Company $company, $data) {
        $parentAccount = ChartOfAccount::where('id', $data['parent_id'])->first();
        if ($data['type'] == 'GROUP') {
            if (!$parentAccount) {
                $chartOfAccount = $this->model->where('company_id', $company->id)->where('level',1)->orderBy('number', 'desc')->first();

                if (!$chartOfAccount) {
                    return [
                        'account_number' => $company->id . '1',
                        'number' => 1,
                        'level' => 1
                    ];
                }
                $nextNumber = $chartOfAccount->number + 1;
                return [
                    'account_number' => $company->id . $nextNumber,
                    'number' => $nextNumber,
                    'level' => 1
                ];
            }
    
            $chartOfAccount = $this->model->where('company_id', $company->id)->where(['parent_id' => $parentAccount->id])->orderBy('number', 'desc')->first();
    
            if (!$chartOfAccount) {
                return [
                    'account_number' => $parentAccount->account_number . '-01',
                    'number' => 1,
                    'level' => $parentAccount->level + 1
                ];
            }
    
            $nextNumber = $chartOfAccount->number + 1;
            $leadingZeros = str_pad('', 2 - strlen($nextNumber), '0'); // Ensure 2 digits
            return [
                'account_number' => $parentAccount->account_number . '-' . $leadingZeros . $nextNumber,
                'number' => $nextNumber,
                'level' => $parentAccount->level + 1
            ];
        }
    
        $chartOfAccount = $this->model->where('company_id', $company->id)->where(['parent_id' => $parentAccount->id])->orderBy('number', 'desc')->first();
    
        if (!$chartOfAccount) {
            return [
                'account_number' => $parentAccount->account_number . '-0001',
                'number' => 1,
                'level' => $parentAccount->level + 1
            ];
        }
    
        $nextNumber = $chartOfAccount->number + 1;
        $leadingZeros = str_pad('', 4 - strlen($nextNumber), '0'); // Ensure 3 digits
        return [
            'account_number' => $parentAccount->account_number . '-' . $leadingZeros . $nextNumber,
            'number' => $nextNumber,
            'level' => $parentAccount->level + 1
        ];
    }
    
    public function getChartOfAccounts($account_type=null)
    {
        return $this->model->CompanyFilter()->where('type', 'DETAIL')
        ->when($account_type, function ($query) use ($account_type) {
            $query->where('account_type', $account_type);
        })
        ->when(request()->has('nature'), function ($query) {
            $query->where('account_nature', request()->string('nature'));
        })
        ->when(request()->has('without'), function ($query) {
            if(request()->boolean('without')){
                $query->whereNot('account_nature', request()->string('account_nature'));
            }
        })
        ->when(request()->has('with_out_linkage'),function($query) {
            if(request()->boolean('with_out_linkage')){
                $query->whereDoesntHave('customerAndVendors')
                ->whereDoesntHave('categories')
                ->whereDoesntHave('accountCategories');
            }
        })
        ->when(request()->has('with_account_id'),function($query) {
            $query->orWhere('id', request()->string('with_account_id'));
        })
        ->when(request()->has('with_out_account_id'),function($query) {
            $query->whereNot('id', request()->string('with_out_account_id'));
        })
        ->get();

        // $query = $this->model->CompanyFilter()->where('type', 'DETAIL');
        // $accountType = $account_type;
        // $without = request()->boolean('without');
        // $nature = request()->string('nature');
        // // return $accountType;
        // // If "without" is true and account_type is provided => exclude it
        // if ($without && $accountType) {
        //     $query->where('account_type', '!=', $accountType);
        // }
        // // Else if account_type is provided => include only that type
        // elseif ($accountType && !$without) {
        //     $query->where('account_type', $accountType);
        // }
        // if(request()->has('nature') && !empty($nature)){
        //     $query->where('account_nature', $nature)->whereDoesntHave('accountCategories', function ($q) {
        //         $q->where('name', 'Petty Cash');
        //     });
        // }
        // Log::info('Account Type: ' . $nature);
        // Log::info('Account Type: ' . $query->toSql());
        // return $query->get();
    }
    
    
    public function getChartOfAccountAmount($account_type=null)
    {
        $category = request()->string('account-category');
        $account_category = AccountCategory::where('name', 'LIKE', "%$category%")->first();
        $data = getAccountAmount($account_category->chart_of_account_id);
        $data['petty_cash_account_id'] = $account_category->chart_of_account_id;
        return $data;
    }

    public function getChartOfAccountForEdit($id,$account_type=null){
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
           if(request()->boolean('without')){
               $query->whereNot('account_nature', request()->string('account_nature'));
           }
       })
       ->when(request()->has('with_out_linkage'),function($query) {
           if(request()->boolean('with_out_linkage')){
               $query->whereDoesntHave('customerAndVendors')
               ->whereDoesntHave('categories')
               ->whereDoesntHave('accountCategories');
           }
       })
       ->when(request()->has('with_account_id'),function($query) {
           $query->orWhere('id', request()->string('with_account_id'));
       })
       ->when(request()->has('with_out_account_id'),function($query) {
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

}
