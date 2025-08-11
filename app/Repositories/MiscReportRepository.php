<?php

namespace App\Repositories;

use App\Models\MiscReport;
use App\Models\Projectable;
use App\Repositories\Interfaces\MiscReportRepositoryInterface;

class MiscReportRepository implements MiscReportRepositoryInterface
{
    protected $model;

    public function __construct(Projectable $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->all();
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

    public function projectExpense(array $data)
    {
        // return $data;

        $periodFilter = periodFilter($data); 
        $projectExpense = Projectable::where('project_id', $data['project_id'])
            ->where($periodFilter) 
            ->with(['project', 'projectable'])->get();

        return $projectExpense;
    }
}
