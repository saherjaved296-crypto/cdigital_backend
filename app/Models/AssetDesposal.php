<?php

namespace App\Models;

use App\Traits\CompanyFilterTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetDesposal extends Model
{
    use CompanyFilterTrait, softDeletes;

    protected $guarded = [];

    protected $fillable = [
        'company_id',
        'number',
        'asset_id',
        'code',
        'date',
        'description',
        'proceed_amount',
        'cost_of_sale',
        'status',
        'approved_date',
        'bank_account_id',
        'cheque_amount',
        'cheque_number',
        'journal_voucher_id',
    ];

    protected $casts = [
        'cost_of_sale' => 'decimal:2',
        'proceed_amount' => 'decimal:2',
        'cheque_amount' => 'decimal:2',
        'number' => 'integer',
    ];

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where('description', 'like', '%'.$search.'%')
                ->orWhere('code', 'like', '%'.$search.'%');
        });
    }

    public function attachment()
    {
        return $this->morphOne(Image::class, 'imageable');
    }

    public function reason()
    {
        return $this->morphOne(Reason::class, 'reasonable');
    }

    public function chequable()
    {
        return $this->morphOne(BankCheque::class, 'chequable');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_id', 'id');
    }

    public function bankAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'bank_account_id', 'id')->where('type', 'DETAIL');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id', 'id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id', 'id');
    }

    public function approved_by()
    {
        return $this->belongsTo(User::class, 'approved_by_id', 'id');
    }

    public function journalVoucher()
    {
        return $this->belongsTo(JournalVoucher::class);
    }
}
