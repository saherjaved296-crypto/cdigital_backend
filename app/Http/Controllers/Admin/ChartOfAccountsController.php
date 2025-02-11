<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Type;
use App\Models\ChartOfAccount;
use App\Models\Company;
use App\Http\Requests\ChartOfAccountRequest;

class ChartOfAccountsController extends Controller
{
    public function index(){
        $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }

        return response()->json([
            'types'=>getChildTypes('account_nature'),
            'companies'=>Company::get(),
            'natures'=>getChildTypes('account_types'),
            'chart_of_accounts' => ChartOfAccount::with('type','nature','company')->orderBy('id','DESC')->paginate($row)->appends(request()->query()),
        ]);
    }
    public function store(ChartOfAccountRequest $request){
      dd('kldf');
      try {
        DB::beginTransaction();
        $chart_of_account = ChartOfAccount::create([
            'name' => $request->name,
            'code' => $request->code,
            'type_id' => $request->type_id,
            'nature_id' => $request->nature_id?$request->nature_id:null,
            'link_with' => $request->link_with?$request->link_with:null,
            'company_id' => $request->company_id?$request->company_id:null,
            'credit_days' => $request->credit_days,
            'open_item' => $request->open_item?'YES':'no',
            'active' => $request->active?'YES':'NO',
            'allow_negative_balance' => $request->allow_negative_balance?'YES':'no',
            'parent_id' => $request->parent_id?$request->parent_id:'',
            // 'created_by_id' => 'creator()',
            // 'updated_by_id' => updator(),
        ]);
        return Redirect::route('chart-of-accounts.index')->with('success', 'Chart of Account created successfully');
        DB::commit();
      } catch (\Throwable $th) {
        DB::rollBack();
        return back()->with('error', $th->getMessage())->withInput();
      }
    }
}
