<?php

namespace App\Helpers;

use App\Customer;
use Illuminate\Database\Eloquent\Builder;

/**
 * Ledger helpers: filter by customers assigned to a salesperson.
 */
class LedgerHelper
{
    /**
     * Customer IDs assigned to this salesperson.
     *
     * @param  int|string  $salespersonId
     * @return array
     */
    public static function customerIdsForSalesperson($salespersonId)
    {
        if (empty($salespersonId)) {
            return [];
        }

        return Customer::where('salesperson_id', $salespersonId)
            ->pluck('id')
            ->all();
    }

    /**
     * Customers for dropdown, optionally limited to one salesperson.
     *
     * @param  int|string|null  $salespersonId
     * @return \Illuminate\Support\Collection  id => nama
     */
    public static function customersForFilter($salespersonId = null)
    {
        $query = Customer::orderBy('nama', 'ASC');

        if (!empty($salespersonId)) {
            $query->where('salesperson_id', $salespersonId);
        }

        return $query->get()->pluck('nama', 'id');
    }

    /**
     * Limit ledger query to customers assigned to this salesperson.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  int|string|null  $salespersonId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function applySalespersonFilter(Builder $query, $salespersonId)
    {
        if (empty($salespersonId)) {
            return $query;
        }

        $ids = self::customerIdsForSalesperson($salespersonId);

        if (empty($ids)) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereIn('customer_id', $ids);
    }

    /**
     * Apply optional date_from / date_to on transaction_date.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string|null  $dateFrom
     * @param  string|null  $dateTo
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function applyDateFilter(Builder $query, $dateFrom, $dateTo)
    {
        if (!empty($dateFrom) && !empty($dateTo)) {
            if ($dateFrom == $dateTo) {
                $query->whereDate('transaction_date', $dateFrom);
            } else {
                $query->whereDate('transaction_date', '>=', $dateFrom)
                      ->whereDate('transaction_date', '<=', $dateTo);
            }
        } elseif (!empty($dateFrom)) {
            $query->whereDate('transaction_date', '>=', $dateFrom);
        } elseif (!empty($dateTo)) {
            $query->whereDate('transaction_date', '<=', $dateTo);
        }

        return $query;
    }

    /**
     * Outstanding balance: SUM(bill_amount) - SUM(amount_paid).
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return float
     */
    public static function outstandingBalance(Builder $query)
    {
        $totalBill = (float) $query->sum('bill_amount');
        $totalPaid = (float) $query->sum('amount_paid');

        return $totalBill - $totalPaid;
    }
}
