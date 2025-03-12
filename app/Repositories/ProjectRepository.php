<?php

namespace App\Repositories;

use App\Models\Projects;
use App\Repositories\Interfaces\ProjectRepositoryInterface;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class ProjectRepository implements ProjectRepositoryInterface
{
    protected $model;

    public function __construct(Projects $model)
    {
        $this->model = $model;
    }

    public function all()
    {
         $row = (int) request('row', 10);

        if ($row < 1 || $row > 100) {
            abort(400, 'The per-page parameter must be an integer between 1 and 100.');
        }
        $projects =  $this->model::filter(request(['search']))->paginate($row)->appends(request()->query());
       
        return $projects;
    }

    public function find($id)
    {
        return $this->model->with('focal_persons','project_sites','project_boqs')->findOrFail($id);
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
        
         $model->focal_persons()->delete();
         $model->project_sites()->delete();
         $model->project_boqs()->delete();
         $model->delete();
         return $model;
    }
}
