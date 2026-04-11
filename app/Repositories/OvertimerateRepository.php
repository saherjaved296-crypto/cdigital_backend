<?php

namespace App\Repositories;

use App\Models\Overtimerate;
use Illuminate\Support\Facades\DB;
use App\Services\Base64FileUploader;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\OvertimerateRepositoryInterface;

class OvertimerateRepository implements OvertimerateRepositoryInterface
{
    protected $model;

    public function __construct(Overtimerate $model)
    {
        $this->model = $model;
    }

    public function all($itemsPerPage = 10, $search = '')
    {
        // return ($search);
        $status =  request()->get('status', '');
        return $this->model
            ->CompanyFilter()
            ->when($search, function ($query) use ($search) {
                $query->where('code', 'LIKE', "%{$search}%");
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->with('attachment')->latest()->paginate($itemsPerPage);
    }

    public function find($id)
    {
        return $this->model->with('attachment')->findOrFail($id);
    }

    public function create(array $data)
    {
        try {
            DB::beginTransaction();

            $overtimeRate = $this->model->create([
                'company_id'           => Auth::user()->company_id,
                'from_date'            => formatDateYmd($data['from_date']),
                'to_date'              => formatDateYmd($data['to_date']),
                'local_night_rate'     => $data['local_night_rate'],
                'out_night_rate'       => $data['out_night_rate'],
                'out_station_rate'     => $data['out_station_rate'],
                'hours'                => $data['hours'],
                'hard_allowance_amount' => $data['hard_allowance_amount'],
                'ltr_amount'           => $data['ltr_amount'],
                'other_amount'         => $data['other_amount'],
                'created_by_id'        => Auth::id(),
                'updated_by_id'        => Auth::id(),
                'created_at'           => now(),
                'updated_at'           => now(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'payroll/overtime-rates');

                $overtimeRate->attachment()->create([
                    'name' => $file['name'],
                    'url' => $file['url'],
                ]);
            }

            DB::commit();

            return $overtimeRate;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }


    public function update($id, array $data)
    {
        $overtimeRate = $this->model->findOrFail($id);

        try {
            DB::beginTransaction();

            $overtimeRate->update([
                'from_date'            => formatDateYmd($data['from_date']),
                'to_date'              => formatDateYmd($data['to_date']),
                'local_night_rate'     => $data['local_night_rate'],
                'out_night_rate'       => $data['out_night_rate'],
                'out_station_rate'     => $data['out_station_rate'],
                'hours'                => $data['hours'],
                'hard_allowance_amount' => $data['hard_allowance_amount'],
                'ltr_amount'           => $data['ltr_amount'],
                'other_amount'         => $data['other_amount'],
                'updated_by_id'        => Auth::id(),
                'updated_at'           => now(),
            ]);

            if (!empty(request()->attachment)) {
                $uploader = new Base64FileUploader();
                $file = $uploader->upload(request()->attachment, 'payroll/overtime-rates');

                if ($overtimeRate->attachment) {
                    $overtimeRate->attachment()->update([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                } else {
                    $overtimeRate->attachment()->create([
                        'name' => $file['name'],
                        'url' => $file['url'],
                    ]);
                }
            }

            DB::commit();

            return $overtimeRate;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }


    public function delete($id)
    {
        $model = $this->model->findOrFail($id);
        $model->delete();
        return $model;
    }

    public function getOvertimeRates()
    {
        return $this->model->first();
    }
}
