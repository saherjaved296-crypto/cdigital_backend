<?php

namespace App\Http\Controllers;

use App\Repositories\Interfaces\ProjectRepositoryInterface;
use Illuminate\Http\Request;

use Illuminate\Validation\Rule;
use App\Models\Projects;
use App\Models\Site;
use App\Models\FocalPersion;
use App\Models\ProjectBoq;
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
            'code'=>$request->code,
            'po_no' => $request->po_no,
            'po_date' => $request->po_date,
            'budget' => $request->budget,
            'client_type' => $request->client_type,
            'department' => $request->department,
            'completion_date'=>$request->completion_date,
            'status' => $request->status,
            'description'=>$request->status,
            // 'created_by_id'=>Auth::user()->id,
            // 'updated_by_id'=>Auth::user()->id,
        ];
        $project = $this->projectRepository->create($data);


        $focal_persions = [];
        foreach ($request->focal_persions as $record) {
            array_push($focal_persions, [
                'project_id'=>$project->id,// Link
                'name'          => $record['name'],
                'designation'   => $record['designation'],
                'email'   => $record['email'],
                'contact'   => $record['contact'],
                'mailing_address'   => $record['mailing_address'],
                'office_phone'   => $record['office_phone'],
            ]);
       }
       FocalPersion::insert($focal_persions);


        $sites = [];
        foreach ($request->sites as $record) {
            array_push($sites, [
                'project_id'=>$project->id,// Link
                'name'          => $record['name'],
                'description'   => $record['description'],
            ]);
       }
       Site::insert($sites);

       $items = [];
        foreach ($request->items as $record) {
            array_push($items, [
                'project_id'=>$project->id,// Link
                'item_id'          => $record['item_id'],
                'code'          => $record['code'],
                //quantity
                'quantity'          => $record['quantity'],
                'unit_price'          => $record['unit_price'],
                'total_price'          => $record['total_price'],
                'description'   => $record['description'],
            ]);
       }
       ProjectBoq::insert($items);
       
    //    return ResponseHelper::success($bankReconcilition,201);


        return response()->json($project, 201);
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
            'department' => $request->department,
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
