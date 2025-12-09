<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JournalVoucherItem extends Model
{
    use softDeletes;

    protected $guarded = [];

    //
    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'account_id', 'id')
            ->select('id', 'name', 'parent_id', 'account_number');
    }

    public function journalVoucher()
    {
        return $this->belongsTo(JournalVoucher::class, 'journal_voucher_id', 'id');
    }
}
