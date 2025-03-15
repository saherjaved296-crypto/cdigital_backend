<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\Models\Type;

use App\Models\Projects;
use App\Models\ProjectBoq;
use App\Models\FocalPersion;
use Illuminate\Http\Request;
use App\Helpers\ResponseHelper;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ProjectRequest;
use Illuminate\Support\Facades\Redirect;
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
        $data = [
            'company_id' => 1,
            'name' => $request->name,
            'code'=>$request->code,
            'po_no' => $request->po_no,
            'po_date' => $request->po_date,
            'budget' => $request->budget,
            'client_type' => $request->client_type,
            'department_id' => $request->department_id,
            'completion_date'=>$request->completion_date,
            'status' => $request->status,
            'description'=>$request->status,
            // 'created_by_id'=>Auth::user()->id,
            // 'updated_by_id'=>Auth::user()->id,
        ];
        $project = $this->projectRepository->update($id,$data);

        // Focal Persons
        FocalPersion::where('project_id', $project->id)->delete();
        foreach ($request->focal_persions as $record) {
            FocalPersion::create([
                'project_id'=>$project->id,
                'name'          => $record['name'],
                'designation'   => $record['designation'],
                'email'   => $record['email'],
                'contact'   => $record['contact'],
                'mailing_address'   => $record['mailing_address'],
                'office_phone'   => $record['office_phone'],
            ]);
        }

        // Sites
        Site::where('project_id', $project->id)->delete();
        foreach ($request->sites as $record) {
            Site::create([
                'project_id'=>$project->id,
                'name'          => $record['name'],
                'description'   => $record['description'],
            ]);
        }

        // Items
        ProjectBoq::where('project_id', $project->id)->delete();
        foreach ($request->items as $record) {
            ProjectBoq::create([
                'project_id'=>$project->id,
                'item_id'          => $record['item_id'],
                'code'          => $record['code'],
                'quantity'          => $record['quantity'],
                'unit_price'          => $record['unit_price'],
                'total_price'          => $record['total_price'],
                'description'   => $record['description'],
            ]);
        }

        return response()->json($project);
    }

    public function destroy($id)
    {
         $this->projectRepository->delete($id);
         return response()->json(null, 204);
    }
}
