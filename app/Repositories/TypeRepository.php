<?php

namespace App\Repositories;

use App\Models\Type;
use App\Repositories\Interfaces\TypeRepositoryInterface;

class TypeRepository implements TypeRepositoryInterface
{
    protected $model;

    public function __construct(Type $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->all();
//        $row = (int) request('row', 10);

//         if ($row < 1 || $row > 100) {
//             abort(400, 'The per-page parameter must be an integer between 1 and 100.');
//         }
       

//         $types =  $this->model::with('parent')->filter(request(['search']))->paginate($row)->appends(request()->query());
//         foreach($types as $type){
//             $type->parentname = $type->parent ? $type->parent->name : null;
//         }
       
//         return $types;
    }
    public function getChildType($parent_type_name)
    {
        $parent_type = $this->model->where('name', $parent_type_name)->first();
        return $this->model->where('parent_id', $parent_type->id)->get();
    }

       
       

//     public function parent(){
//         $types =  $this->model::select('id','name','parent_id')->where('parent_id',null)->get();
//         return $types;
//     }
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
