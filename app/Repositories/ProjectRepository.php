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

        $projects =  $this->model::CompanyFilter()->filter(request(['search']))->latest()->paginate($row)->appends(request()->query());

        return $projects;
    }

    public function find($id)
    {
        return $this->model->with([
            'focal_persons',
            'project_sites' => function ($query) {
                $query->withCount('purchase_requisitions'); // 👈 requisition count
            },
            'project_boqs' => function ($query) {
                $query->with(['item']) // load item
                    ->withCount('purchase_quotation_items'); // 👈 quotation count
            },
            'customer',
            'department',
            // 'purchaseRequisitions',
        ])->findOrFail($id);
    }

    public function create(array $data)
    {

        $current_year = date('y');
        $code = generateVoucherCode('projects', 'code', 12, 'PJD-', $current_year);

        DB::beginTransaction();
        try {

            // Create Project
            $project = $this->model->create([
                'company_id'            => Auth::user()->company_id,
                'name'            => $data['name'],
                'code'            => $code,
                'po_no'            => $data['po_no'],
                'po_date' => formatDateYmd($data['po_date']),
                'completion_date'   => formatDateYmd($data['completion_date']),
                'customer_id'            => $data['customer_id'],
                'po_total_price'            => $data['po_price'],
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
                    ]);
                }
            }

            if (!empty($focal_persions)) {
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

            if (!empty($sites)) {
                Site::insert($sites);
            }

            // Prepare Items for Bulk Insert
            $items = [];
            if (!empty($data['items'])) {
                foreach ($data['items'] as $item) {
                    array_push($items, [
                        'project_id' => $project->id,
                        'item_id'          => $item['item_id'],
                        'quantity'          => $item['quantity'],
                        'po_unit_price'          => $item['unit_price'],
                        'budget_unit_price'          => $item['budget_price'],
                    ]);
                }
            }

            if (!empty($items)) {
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
        // return $data;
        $model = $this->model->findOrFail($id);
        DB::beginTransaction();
        try {

            // Update Project
            $model->update([
                'company_id'            => Auth::user()->company_id,
                'name'            => $data['name'],
                'po_no'            => $data['po_no'],
                'po_date' => formatDateYmd($data['po_date']),
                'completion_date'   => formatDateYmd($data['completion_date']),
                'customer_id'            => $data['customer_id'],
                'po_total_price'            => $data['po_price'],
                'status' => $data['status'] ? 'ACTIVE' : 'COMPLETED',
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
                    ]);
                }
            }

            if (!empty($focal_persions)) {
                FocalPersion::insert($focal_persions);
            }

            // Prepare Sites for Bulk Insert
            $sites = [];

            if (!empty($data['removedSiteItemIds'])) {
                Site::whereIn('id', $data['removedSiteItemIds'])->delete();
            }


            if (!empty($data['sites'])) {
                foreach ($data['sites'] as $site) {
                    if (!empty($site['id'])) {
                        // Update if ID exists
                        Site::where('id',$site['id'])->update(
                            
                            [
                                'project_id'  => $id,
                                'name'        => $site['name'],
                                'description' => $site['description'],
                            ]
                        );
                    } else {
                        // Create if ID is missing
                        Site::create([
                            'project_id'  => $id,
                            'name'        => $site['name'],
                            'description' => $site['description'],
                        ]);
                    }
                }
            }


            // Prepare Items for Bulk Insert
            $items = [];

            if (!empty($data['removedprojectBoqItemIds'])) {
                ProjectBoq::whereIn('id', $data['removedprojectBoqItemIds'])->delete();
            }
            if (!empty($data['items'])) {
                foreach ($data['items'] as $item) {
                    if (!empty($item['id'])) {
                        // Update if ID exists
                        ProjectBoq::where('id',$item['id'])->update(
                           
                            [
                                'project_id'        => $id,
                                'item_id'           => $item['item_id'],
                                'quantity'          => $item['quantity'],
                                'po_unit_price'     => $item['po_unit_price'],
                                'budget_unit_price' => $item['budget_unit_price'],
                            ]
                        );
                    } else {
                        // Create if ID is missing
                        ProjectBoq::create([
                            'project_id'        => $id,
                            'item_id'           => $item['item_id'],
                            'quantity'          => $item['quantity'],
                            'po_unit_price'     => $item['po_unit_price'],
                            'budget_unit_price' => $item['budget_unit_price'],
                        ]);
                    }
                }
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

    public function getProjects()
    {
        return $this->model->CompanyFilter()->when(request()->has('customer_id'), function ($query) {
            $query->where('customer_id', request()->customer_id);
        })->get();
    }

    public function getProjectBoqs($id)
    {
        return ProjectBoq::where('project_id', $id)->get();
    }
}
