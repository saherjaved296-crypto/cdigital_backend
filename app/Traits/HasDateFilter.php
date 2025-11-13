<?php

namespace App\Traits;

use Carbon\Carbon;

trait HasDateFilter
{
    /**
     * Apply a date-based filter to any model.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  \Illuminate\Support\Collection|array  $filters
     * @param  string  $column
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFilterByDate($query, $filters, $column = 'created_at')
    {
        $type = data_get($filters, 'type');
        $from = data_get($filters, 'from_date');
        $to = data_get($filters, 'to_date');

        // Helper closure to parse your custom d-m-Y format safely
        $parseDate = function ($date) {
            try {
                return Carbon::createFromFormat('d-m-Y', $date);
            } catch (\Exception $e) {
                return null; // gracefully skip invalid dates
            }
        };

        // Automatically qualify column with table name
        $table = $query->getModel()->getTable();
        $qualifiedColumn = str_contains($column, '.') ? $column : "{$table}.{$column}";

        switch (strtoupper($type)) {
            case 'DAY':
                $query->whereDate($qualifiedColumn, Carbon::today());
                break;

            case 'WEEK':
                $query->whereBetween($qualifiedColumn, [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek(),
                ]);
                break;

            case 'MONTH':
                $query->whereBetween($qualifiedColumn, [
                    Carbon::now()->startOfMonth(),
                    Carbon::now()->endOfMonth(),
                ]);
                break;

            case 'RANGE':
                $fromDate = $parseDate($from);
                $toDate = $parseDate($to);

                if ($fromDate && $toDate) {
                    $query->whereBetween($qualifiedColumn, [
                        $fromDate->startOfDay(),
                        $toDate->endOfDay(),
                    ]);
                }
                break;

            default:
                // Optional: fallback to current month
                $query->whereBetween($qualifiedColumn, [
                    Carbon::now()->startOfMonth(),
                    Carbon::now()->endOfMonth(),
                ]);
                break;
        }

        return $query;
    }
}
