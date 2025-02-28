<?php

namespace App\Http\Controllers;

use App\Repositories\Interfaces\ProjectRepositoryInterface;
use Illuminate\Http\Request;

use Illuminate\Validation\Rule;
use App\Models\Projects;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\ProjectRequest;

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
        $data = [
            'company_id' => 1,
            'name' => $request->name,
            'code' => $request->code,
            'status' => $request->status,
            'description'=>$request->status,
           
            // 'country_id'=>$request->mycountry,
            // 'city_id'=>$request->mycity,

            // 'created_by_id'=>Auth::user()->id,
            // 'updated_by_id'=>Auth::user()->id,
        ];
        $project = $this->projectRepository->create($data);
        return response()->json($project, 201);
    }

    public function update(Request $request, $id)
    {
        $project = $this->projectRepository->update($id, $request->all());
        return response()->json($project);
    }

    public function destroy($id)
    {
        $this->projectRepository->delete($id);
        return response()->json(null, 204);
    }
}
