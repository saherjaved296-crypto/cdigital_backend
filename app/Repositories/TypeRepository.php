<?php

namespace App\Repositories;

use App\Models\Type;
use App\Models\TypeItem;
use App\Repositories\Interfaces\TypeRepositoryInterface;

class TypeRepository implements TypeRepositoryInterface
{
    protected $model;

    public function __construct(Type $model)
    {
        $this->model = $model;
    }

    public function all($type=null)
    {
       $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }
        $types =  $this->model::with('parent')
        ->when($type === 'Group', function ($query) {
            $query->whereNull('parent_id');
        })
        ->when($type === 'Item', function ($query) {
            $query->whereNotNull('parent_id');
        })
        ->filter(request(['search']))->paginate($row)->appends(request()->query());
        foreach($types as $type){
            $type->parentname = $type->parent ? $type->parent->name : null;
        }
       
        return $types;
    }
    public function getDropdownItems($type=null){
        $type = $this->model->where('name',$type)->first();
        // dd($type);
        return $this->model->where('parent_id',$type->id)->get();
    }
    public function getParentTypes(){
        return $this->model->where('parent', null)->get();
    }

    public function getChildType($parent_type_name)
    {
        $parent_type = $this->model->where('name', $parent_type_name)->first();
        
        return $this->model::where('parent_id', $parent_type->id)->get();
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
}
