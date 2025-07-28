<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\PettyCashRepositoryInterface;
use Illuminate\Http\Request;

class PettyCashController extends Controller
{
    protected $pettyCashRepository;

    public function __construct(PettyCashRepositoryInterface $pettyCashRepository)
    {
        $this->pettyCashRepository = $pettyCashRepository;
    }

    public function index(Request $request)
    {
        $itemsPerPage = $request->input('itemsPerPage', 10);
        $search = $request->input('search', '');
        $pettyCashs = $this->pettyCashRepository->all($itemsPerPage, $search);
        return ResponseHelper::success($pettyCashs);
    }

    public function show($id)
    {
        $pettyCash = $this->pettyCashRepository->find($id);
       
        if($pettyCash['success'] == true){
            return ResponseHelper::success($pettyCash['data'],200);
        }
        return ResponseHelper::error($pettyCash['message'],400);
    }

    public function store(Request $request)
    {
        $pettyCash = $this->pettyCashRepository->create($request->all());
        if($pettyCash['success'] == true){
            return ResponseHelper::success($pettyCash,201);
        }

        return ResponseHelper::error($pettyCash['message'],400);
    }

    public function update(Request $request, $id)
    {
        $pettyCash = $this->pettyCashRepository->update($id, $request->all());
        if($pettyCash['success'] == true){
            return ResponseHelper::success($pettyCash,201);
        }

        return ResponseHelper::error($pettyCash['message'],400);
    }

    public function destroy($id)
    {
        $this->pettyCashRepository->delete($id);
        return ResponseHelper::success(null);
    }

    public function postPettyCash(Request $request,$id)
    {
        $pettyCash = $this->pettyCashRepository->postPettyCash($id,$request->all());
        if($pettyCash['success'] == true){
            return ResponseHelper::success($pettyCash,201);
        }

        return ResponseHelper::error($pettyCash['message'],400);
    }

    public function getPettyCahes(){
        $pettyCashes = $this->pettyCashRepository->getPettyCahes();
        if($pettyCashes['success'] == true){
            return ResponseHelper::success($pettyCashes['data'],200);
        }
        return ResponseHelper::error($pettyCashes['message'],400);
    }
    
}
