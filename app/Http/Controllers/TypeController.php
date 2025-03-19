<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\TypeRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\TypeRequest;
use App\Models\Demography;

class TypeController extends Controller
{
    protected $typeRepository;

    public function __construct(TypeRepositoryInterface $typeRepository)
    {
        $this->typeRepository = $typeRepository;
    }

    public function index()
    {
        $types = $this->typeRepository->all();
        return ResponseHelper::success($types);
    }
    public function getCountries(){
        $countries = Demography::where('type','COUNTRY')->get();
        return ResponseHelper::success($countries,200);
    }

    public function getCities(){
        $countries = Demography::where('type','CITY')->get();
        return ResponseHelper::success($countries,200);
    }

    public function getParentTypes(){
        $parents = $this->typeRepository->getParentTypes();
        return ResponseHelper::success($parents,200);
    }
    public function getChildType($parent_type_name){
        $types = $this->typeRepository->getChildType(parent_type_name: $parent_type_name);
        return ResponseHelper::success($types);
    }
    public function edit($id)
    {
        $type = $this->typeRepository->find($id);
        return response()->json($type);
    }


    public function show($id)
    {
        $type = $this->typeRepository->find($id);
        return ResponseHelper::success($type);
    }
    public function store(TypeRequest $request)
    {
        $validatedData = $request->validated();
        $type = $this->typeRepository->create($request->all());
        return ResponseHelper::success($type,201);
    }

   
    public function update(TypeRequest $request, $id)
    {
        $validatedData = $request->validated();

        $type = $this->typeRepository->update($id, $request->all());

        return ResponseHelper::success($type);
    }

    public function destroy($id)
    {
        $this->typeRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
