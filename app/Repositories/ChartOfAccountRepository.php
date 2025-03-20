<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use App\Models\Company;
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
        return $this->model->orderBy('account_number')->get();
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }
    public function getParent()
    {
        return $this->model->where('type',"GROUP")->orderBy('account_number','ASC')->get();
    }

    public function create(array $data)
    {
        return $data;
        $company_id = Company::where('id',Auth::user()->company_id)->first();
        $response = $this->generateAccountNumber($company_id,$data['parent_id']);
        // return $response;
        $account_number = '1';
        return $this->model->create([
            'company_id' => Auth::user()->company_id,
            'parent_id' => $data['parent_id'],
            'account_type_id' => $data['account_type_id'],
            'account_nature_id' => $data['account_nature_id'],
            // 'account_category_id' => $data['account_category_id'],
            'type' => $data['type'],
            'name' => $data['name'],
            'account_number' => $response['account_number'],
            'level' => $response['level'],
            'number' => $response['number'],
            'open_item' => $data['open_item'],
            'is_active' => $data['active'],
            'allow_negative_balance' => $data['allow_negative_balance'],
            // 'extention' => $data['extention'],
            'credit_days' => $data['credit_days'],
            // 'credit_limit' => $data['credit_limit'],
        ]);
    }

    private function generateAccountNumber(Company $company,$parent_id){
        $parentAccount = ChartOfAccount::where('id',$parent_id)->first();
        if(!$parentAccount){
            $chartOfAccount = $this->model->where('company_id',$company->id)->orderBy('number','desc')->first();
            if(!$chartOfAccount){
                return [
                    'account_number' => $company->id.'1',
                    'number' => 1,
                    'level' => 1
                ];
            }
            return [
                'account_number' => $company->id.$chartOfAccount->number + 1,
                'number' => $chartOfAccount->number + 1,
                'level' => 1
            ];
           
        }

        
        $chartOfAccount = $this->model->where('company_id',$company->id)->where('level',$parentAccount->level+1)->orderBy('number','desc')->first();
                if(!$chartOfAccount){
                    return [
                        'account_number' => $parentAccount->account_number.'-'.'01',
                        'number' => 1,
                        'level' => $parentAccount->level+1
                    ];
                }
                return [
                    'account_number' => $parentAccount->account_number.'-0'.$chartOfAccount->number + 1,
                    'number' => $chartOfAccount->number + 1,
                    'level' => $parentAccount->level+1
                ];
        
        switch ($parentAccount->level) {
            case 1:
                $chartOfAccount = $this->model->where('company_id',$company->id)->where('level',$parentAccount->level+1)->orderBy('number','desc')->first();
                if(!$chartOfAccount){
                    return [
                        'account_number' => $parentAccount->account_number.'-'.'01',
                        'number' => 1,
                        'level' => $parentAccount->level+1
                    ];
                }
                return [
                    'account_number' => $parentAccount->account_number.'-0'.$chartOfAccount->number + 1,
                    'number' => $chartOfAccount->number + 1,
                    'level' => $parentAccount->level+1
                ];
                break;
            case 2:
                return 0;
                break;
            case 3:
                return 0;
                break;
            case 4:
                return 0;
                break;
            case 5:
                return 0;
                break;
            
            default:
                return 0;
                break;
        }
        return 0;
        $chartOfAccount = $this->model->where('company_id',$company->id)->where('parent_id',$parent_id)->orderBy('number','desc')->first();
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        $model->update($data);
        return $model;
    }

    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }
}
