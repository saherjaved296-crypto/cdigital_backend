<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Projects extends Model
{
    use SoftDeletes,CompanyFilterTrait;
    protected $guarded=[];
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%')
            ->orWhere('code', 'like', '%' . $search . '%')
            ->orWhere('po_no', 'like', '%' . $search . '%')
            ->orWhereRaw("DATE_FORMAT(po_date, '%d-%m-%Y') = ?", [$search])
            ->orWhereRaw("DATE_FORMAT(completion_date, '%d-%m-%Y') = ?", [$search]);
        });
        Log::info($query->toSql()  .' '. request()->court_id .' '. $filters['search']);
    }
    public function focal_persons(){
        return $this->hasMany(FocalPersion::class,'project_id');
    } 
    public function project_sites(){
        return $this->hasMany(Site::class,'project_id');
    } 
    public function project_boqs(){
        return $this->hasMany(ProjectBoq::class,'project_id');
    } 
    
    public function customer()
    {
        return $this->belongsTo(CustomerAndVendor::class, 'customer_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Type::class, 'department_id', 'id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }
    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by_id', 'id');
    }
    public function updated_by()
    {
        return $this->belongsTo(User::class, 'updated_by_id', 'id');
    }
    public function purchase_quotations()
    {
        return $this->hasMany(PurchaseQuotation::class, 'project_id', 'id');
    }
   
}
