<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Repositories\Interfaces\TypeRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\TypeRequest;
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

    public function edit($id)
    {
        $type = $this->typeRepository->find($id);
        return response()->json($type);
    }
    public function types_parent()
    {
        $parent = $this->typeRepository->parent();
        return ResponseHelper::success($parent);
    }

    public function show($id)
    {
        $type = $this->typeRepository->find($id);
        return ResponseHelper::success($type);
    }

    public function store(TypeRequest $request)
    {
        $data = [
            'name' => $request->name,
            'parent_Id' => $request->parent_id,
            'description'=>$request->description,
        ];
        $type = $this->typeRepository->create($data);
        return ResponseHelper::success($type,201);
    }

    public function update(Request $request, $id)
    {
        $data = [
            'name' => $request->name,
            'parent_Id' => $request->parent_id,
            'description'=>$request->description,
        ];
        $type = $this->typeRepository->update($id, $data);
        return ResponseHelper::success($type);
    }

    public function destroy($id)
    {
        $this->typeRepository->delete($id);
        return ResponseHelper::success(null);
    }
}
