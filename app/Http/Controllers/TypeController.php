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

    public function all($type=null)
    {
        $types = $this->typeRepository->all($type);
        return ResponseHelper::success($types);
    }

    public function getParentTypes(){
        $parents = $this->typeRepository->getParentTypes();
        return ResponseHelper::success($parents,200);
    }
    public function dropdownItems($type=null){
        $dropdownItems = $this->typeRepository->getDropdownItems($type);
        return ResponseHelper::success($dropdownItems,200);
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
