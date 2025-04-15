<?php

namespace App\Repositories;

use App\Models\Site;
use App\Models\Projects;
use App\Models\ProjectBoq;
use App\Models\FocalPersion;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Carbon\Carbon;
use App\Repositories\Interfaces\ProjectRepositoryInterface;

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
        return $this->model->with([
            'focal_persons', 
            'project_sites', 
            'project_boqs.item', 
            'customer',
            'department',
            'purchaseRequisitions',
        ])->findOrFail($id);
    }

    public function create(array $data)
    {
        DB::beginTransaction();

        try {

            // Create Project
            // return Auth::user();
            $project = $this->model->create([
                'company_id'            => Auth::user()->company_id,
                'name'            => $data['name'],
                'code'            => $data['code'],
                'po_no'            => $data['po_no'],
                'po_date' => $data['po_date'],
                'budget'          => $data['budget'],
                'client_type'       => $data['client_type'],
                'department_id'          => $data['department_id'],
                'completion_date'   => $data['completion_date'],
                'customer_id'            => $data['customer_id'],
                'status'   => 'ACTIVE',
                'description'   => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare FocalPersion for Bulk Insert
            $focal_persions = [];
            if (!empty($data['focal_persions'])) {
                foreach ($data['focal_persions'] as $focal_person) {
                    array_push($focal_persions, [
                        'project_id' => $project->id, 
                        'name'          => $focal_person['name'],
                        'designation'   => $focal_person['designation'],
                        'email'   => $focal_person['email'],
                        'contact'   => $focal_person['contact'],
                        'mailing_address'   => $focal_person['mailing_address'],
                        'office_phone'   => $focal_person['office_phone'],
                    ]);
                }
            }

            if(!empty($focal_persions)){
                FocalPersion::insert($focal_persions);
            }

            // Prepare Sites for Bulk Insert
            $sites = [];
            if (!empty($data['sites'])) {
                foreach ($data['sites'] as $site) {
                    array_push($sites, [
                        'project_id' => $project->id, 
                        'name'          => $site['name'],
                        'description'   => $site['description'],
                    ]);
                }
            }

            if(!empty($sites)){
                Site::insert($sites);
            }

            // Prepare Items for Bulk Insert
            $items = [];
            if (!empty($data['items'])) {
                foreach ($data['items'] as $item) {
                    array_push($items, [
                        'project_id' => $project->id, 
                        'item_id'          => $item['item_id'],
                        'code'          => $item['code'],
                        'quantity'          => $item['quantity'],
                        'unit_price'          => $item['unit_price'],
                        'total_price'          => $item['total_price'],
                    ]);
                }
            }

            if(!empty($items)){
                ProjectBoq::insert($items);
            }

            DB::commit();
            return $project;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update($id, array $data)
    {
        $model = $this->model->findOrFail($id);
        DB::beginTransaction();
        
        $po_date= Carbon::parse($data['po_date'])->format('Y-m-d');
        $complettion_date= Carbon::parse($data['completion_date'])->format('Y-m-d');
        try {

            // Update Project
            $model->update([
                'company_id'            => Auth::user()->company_id,
                'name'            => $data['name'],
                'code'            => $data['code'],
                'po_no'            => $data['po_no'],
                'po_date' => $po_date,
                'budget'          => $data['budget'],
                'client_type'       => $data['client_type'],
                'department_id'          => $data['department_id'],
                'completion_date'   => $complettion_date,
                'customer_id'            => $data['customer_id'],
                'status'   => 'ACTIVE',
                'description'   => $data['description'],
                'created_by_id'    => Auth::id(),
                'updated_by_id'    => Auth::id(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            // Prepare FocalPersion for Bulk Insert
            $focal_persions = [];
            if (!empty($data['focal_persions'])) {

                FocalPersion::where('project_id', $id)->delete();

                foreach ($data['focal_persions'] as $focal_person) {
                    array_push($focal_persions, [
                        'project_id' => $id, 
                        'name'          => $focal_person['name'],
                        'designation'   => $focal_person['designation'],
                        'email'   => $focal_person['email'],
                        'contact'   => $focal_person['contact'],
                        'mailing_address'   => $focal_person['mailing_address'],
                        'office_phone'   => $focal_person['office_phone'],
                    ]);
                }
            }

            if(!empty($focal_persions)){
                FocalPersion::insert($focal_persions);
            }

            // Prepare Sites for Bulk Insert
            $sites = [];
            if (!empty($data['sites'])) {

                Site::where('project_id', $id)->delete();

                foreach ($data['sites'] as $site) {
                    array_push($sites, [
                        'project_id' => $id, 
                        'name'          => $site['name'],
                        'description'   => $site['description'],
                    ]);
                }
            }

            if(!empty($sites)){
                Site::insert($sites);
            }

            // Prepare Items for Bulk Insert
            $items = [];
            if (!empty($data['items'])) {

                ProjectBoq::where('project_id', $id)->delete();

                foreach ($data['items'] as $item) {
                    array_push($items, [
                        'project_id' => $id, 
                        'item_id'          => $item['item_id'],
                        'code'          => $item['code'],
                        'quantity'          => $item['quantity'],
                        'unit_price'          => $item['unit_price'],
                        'total_price'          => $item['quantity'] * $item['unit_price'],
                    ]);
                }
            }

            if(!empty($items)){
                ProjectBoq::insert($items);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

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

    public function getCustomerProjects($id)
    {
        return $this->model->where('customer_id', $id)->get();
    }


}
