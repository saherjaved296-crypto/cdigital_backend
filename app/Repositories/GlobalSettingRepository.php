<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\Transaction;
use App\Models\GlobalSetting;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\GlobalSettingRepositoryInterface;

class GlobalSettingRepository implements GlobalSettingRepositoryInterface
{
    protected $model;

    public function __construct(GlobalSetting $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        $authUser = Auth::user();
        // return $authUser;
        return $this->model->where('company_id', $authUser->company_id)->first();
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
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

    public function getRecords(array $data)
    {
        // return $data;
        $modelName = $data['model_name'];
        $modelClass = "App\\Models\\{$modelName}";

        if (!class_exists($modelClass)) {
            return [
                'success' => false,
                'message' => 'Model not found.'
            ];
        }

        $records = $modelClass::CompanyFilter()->where('status', 'POSTED')->get();

        return [
            'success' => true,
            'data' => $records,
        ];
    }

    public function unpost(array $data)
    {
        $modelName = $data['model_name'];
        $modelClass = "App\\Models\\{$modelName}";

        if (!class_exists($modelClass)) {
            return [
                'success' => false,
                'message' => 'Model not found'
            ];
        }

        $modelInstance = $modelClass::find($data['record_id']);

        if (!$modelInstance) {
            return [
                'success' => false,
                'message' => 'Record not found'
            ];
        }

        if ($modelInstance->status !== 'POSTED') {
            return [
                'success' => false,
                'message' => 'Record is not posted'
            ];
        }

        DB::beginTransaction();
        try {
            // Update status to PENDING
            $modelInstance->update([
                'status' => 'PENDING',
                'updated_by_id' => Auth::id(),
            ]);

            // Find related transaction
            $transaction = Transaction::where('transactionable_id', $modelInstance->id)
                ->where('transactionable_type', $modelClass)
                ->first();

            if ($transaction) {
                TransactionDetail::where('transaction_id', $transaction->id)->delete();
                $transaction->delete();
            }

            DB::commit();

            return [
                'success' => true,
                'message' => 'Record successfully unposted and transactions removed',
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Failed to unpost record',
                'error' => $e->getMessage(),
            ];
        }
    }
}
