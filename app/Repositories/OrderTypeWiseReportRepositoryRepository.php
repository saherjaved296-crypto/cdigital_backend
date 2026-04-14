<?php

namespace App\Repositories;

use App\Models\PurchaseOrder;
use App\Repositories\Interfaces\OrderTypeWiseReportRepositoryInterface;

class OrderTypeWiseReportRepository implements OrderTypeWiseReportRepositoryInterface
{
    protected $model;

    public function __construct(PurchaseOrder $model)
    {
        $this->model = $model;
    }

   public function all($filters)
{
    $query = \App\Models\PurchaseOrder::with('purchaseQuotation.vendor');

    // ✅ FIXED: item_type filter
    if (!empty($filters['item_type'])) {
        $query->where('type', strtoupper($filters['item_type']));
    }

    // Date filters
    if (!empty($filters['from_date'])) {
        $query->whereDate('purchase_order_date', '>=', $filters['from_date']);
    }

    if (!empty($filters['to_date'])) {
        $query->whereDate('purchase_order_date', '<=', $filters['to_date']);
    }

    return $query->latest()->get();
}
}