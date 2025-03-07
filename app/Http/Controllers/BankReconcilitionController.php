<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Models\BankReconcilition;
use App\Repositories\Interfaces\BankReconcilitionRepositoryInterface;
use Illuminate\Http\Request;
use App\MOdels\BankReconcilitionPayment;
use App\Http\Requests\BankReconcilitionRequest;

class BankReconcilitionController extends Controller
{
    protected $bankReconcilitionRepository;

    public function __construct(BankReconcilitionRepositoryInterface $bankReconcilitionRepository)
    {
        $this->bankReconcilitionRepository = $bankReconcilitionRepository;
    }

    public function index()
    {
        $bankReconcilitions = $this->bankReconcilitionRepository->all();
        return ResponseHelper::success($bankReconcilitions);
    }

    public function show($id)
    {
        $bankReconcilition = $this->bankReconcilitionRepository->find($id);
        return ResponseHelper::success($bankReconcilition);
    }

    public function store(BankReconcilitionRequest $request)
    {

        $data = [
            'bank_name' => $request->bank,
            'balance_books' => $request->balance,
            'cheque_no' => $request->check_no,
            'list_cheque' => $request->presented ?'PRESENT':'NOT PRESENT',
            'type'=>'BANK_RECONCILITION',
        ];
        $bankReconcilition = $this->bankReconcilitionRepository->create($data);
        
        $bank_reconciliation_payments = [];

        foreach ($request->bank_reconciliation_payments as $record) {
             array_push($bank_reconciliation_payments, [
                 'voucher_no'          => $record['voucher_no'],
                 'cheque_no'           => $record['cheque_no'],
                 'cheque_date'         => $record['cheque_date'], 
                 'description'         => $record['description'],
                 'cheque_amount'       => $record['cheque_amount'],
                 'present'=>$request->presendted_notPresented?'YES':'NO',
                 'bank_reconcilition_id' => $bankReconcilition->id, // Link
             ]);
        }
        BankReconcilitionPayment::insert($bank_reconciliation_payments);
        return ResponseHelper::success($bankReconcilition,201);
    }

    public function edit($id)
    {
        $bankReconcilition = $this->bankReconcilitionRepository->find($id);

        return ResponseHelper::success($bankReconcilition);
    }

    public function update(Request $request, $id)
    {
        $data = [
            'bank_name' => $request->bank,
            'balance_books' => $request->balance,
            'cheque_no' => $request->check_no,
            'list_cheque' => $request->presented ?'PRESENT':'NOT PRESENT',
            'type'=>'BANK_RECONCILITION',
        ];

        $bankReconcilition = $this->bankReconcilitionRepository->update($id, $data);
        // Loop through each bank reconciliation payment record
        BankReconcilitionPayment::where('bank_reconcilition_id', $bankReconcilition->id)->delete();
        foreach ($request->bank_reconciliation_payments as $record) {
            // Delete all existing records related to this bank reconciliation
            // Create new records (in your case, you're iterating through the new data in $request)
            BankReconcilitionPayment::create([
                'voucher_no' => $record['voucher_no'],
                'cheque_no' => $record['cheque_no'],
                'cheque_date' => $record['cheque_date'],
                'description' => $record['description'],
                'cheque_amount' => $record['cheque_amount'],
                'present' => isset($record['present']) && $record['present'] ? 'YES' : 'NO',
                'bank_reconcilition_id' => $bankReconcilition->id,
            ]);
        }
        

        return ResponseHelper::success($bankReconcilition);
    }

    public function destroy($id)
    {
        $this->bankReconcilitionRepository->delete($id);



        $company->contacts()->delete();

        return ResponseHelper::success(null);
    }
}
