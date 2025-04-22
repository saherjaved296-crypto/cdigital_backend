<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Repositories\Interfaces\ProjectRepositoryInterface;

class ProjectController extends Controller
{
    protected $projectRepository;

    public function __construct(ProjectRepositoryInterface $projectRepository)
    {
        $this->projectRepository = $projectRepository;
    }

    public function index()
    {
        $projects = $this->projectRepository->all();
        return response()->json($projects);
    }

    public function show($id)
    {
        $project = $this->projectRepository->find($id);
        return response()->json($project);
    }

    public function edit($id)
    {
        $project = $this->projectRepository->find($id);
        return response()->json($project);
    }

    public function store(ProjectRequest $request)
    {
        $project = $this->projectRepository->create($request->all());
        return ResponseHelper::success($project,201);
    }

    public function update(Request $request, $id)
    {
        $project = $this->projectRepository->update($id, $request->all());
        return ResponseHelper::success($project);
    }

    public function destroy($id)
    {
         $this->projectRepository->delete($id);
         return response()->json(null, 204);
    }

    public function getCustomerProjects($id)
    {
        $projects = $this->projectRepository->getCustomerProjects($id);
        return response()->json($projects);
    }
    public function getProjectBoqs($id)
    {
        $projectBoqs = $this->projectRepository->getProjectBoqs($id);
        return response()->json($projectBoqs);
    }
}
