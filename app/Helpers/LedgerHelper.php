<?php

namespace App\Helpers;

use App\Customer;
use App\Ledger;
use App\Product_Keluar;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Ledger helpers: salesperson ↔ customer association and filter helpers.
 *
 * Salesperson reports are bill-wise:
 * - bills from product_keluar.user_id (matched by bill_number)
 * - ledger rows with ledgers.salesman_id (payments / manual entries)
 *
 * Shared customers are fine — each salesperson only sees their own bills.
 */
class LedgerHelper
{
    /**
     * Distinct customer IDs linked to a salesperson via sales or ledger rows.
     *
     * @param  int|string  $salespersonId
     * @return array
     */
    public static function customerIdsForSalesperson($salespersonId)
    {
        if (empty($salespersonId)) {
            return [];
        }

        $fromSales = Product_Keluar::where('user_id', $salespersonId)
            ->whereNotNull('customer_id')
            ->distinct()
            ->pluck('customer_id');

        $fromLedger = Ledger::where('salesman_id', $salespersonId)
            ->whereNotNull('customer_id')
            ->distinct()
            ->pluck('customer_id');

        return $fromSales->merge($fromLedger)->unique()->values()->all();
    }

    /**
     * Bill numbers created by this salesperson (sale orders).
     *
     * @param  int|string  $salespersonId
     * @return array
     */
    public static function billNumbersForSalesperson($salespersonId)
    {
        if (empty($salespersonId)) {
            return [];
        }

        return Product_Keluar::where('user_id', $salespersonId)
            ->whereNotNull('bill_number')
            ->distinct()
            ->pluck('bill_number')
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
            $ids = self::customerIdsForSalesperson($salespersonId);

            if (empty($ids)) {
                return collect();
            }

            $query->whereIn('id', $ids);
        }

        return $query->get()->pluck('nama', 'id');
    }

    /**
     * Customer IDs sold by this salesperson that also appear under another salesperson.
     *
     * @param  int|string  $salespersonId
     * @return array
     */
    public static function sharedCustomerIds($salespersonId)
    {
        $ownIds = self::customerIdsForSalesperson($salespersonId);

        if (empty($ownIds)) {
            return [];
        }

        return Product_Keluar::whereIn('customer_id', $ownIds)
            ->where('user_id', '!=', $salespersonId)
            ->whereNotNull('user_id')
            ->distinct()
            ->pluck('customer_id')
            ->all();
    }

    /**
     * Shared customers with this salesperson's bill-wise outstanding (for investigation).
     *
     * Each item: id, name, outstanding, other_salespersons
     *
     * @param  int|string  $salespersonId
     * @return \Illuminate\Support\Collection
     */
    public static function sharedCustomersSummary($salespersonId)
    {
        $sharedIds = self::sharedCustomerIds($salespersonId);

        if (empty($sharedIds)) {
            return collect();
        }

        $customers = Customer::whereIn('id', $sharedIds)
            ->orderBy('nama', 'ASC')
            ->get(['id', 'nama']);

        $otherNames = Product_Keluar::whereIn('customer_id', $sharedIds)
            ->where('user_id', '!=', $salespersonId)
            ->whereNotNull('user_id')
            ->join('users', 'users.id', '=', 'product_keluar.user_id')
            ->select('product_keluar.customer_id', 'users.name')
            ->distinct()
            ->get()
            ->groupBy('customer_id')
            ->map(function ($rows) {
                return $rows->pluck('name')->unique()->sort()->values()->implode(', ');
            });

        return $customers->map(function ($customer) use ($salespersonId, $otherNames) {
            $query = Ledger::where('customer_id', $customer->id);
            self::applySalespersonFilter($query, $salespersonId);

            return (object) [
                'id' => $customer->id,
                'name' => $customer->nama,
                'outstanding' => self::outstandingBalance($query),
                'other_salespersons' => $otherNames->get($customer->id, ''),
            ];
        })->filter(function ($row) {
            // Hide cleared (0.00) — only show shared customers with pending
            return abs((float) $row->outstanding) > 0.00001;
        })->values();
    }

    /**
     * Limit ledger query to this salesperson's bills only (bill-wise).
     *
     * Includes:
     * 1) ledgers.salesman_id = salesperson
     * 2) ledgers.bill_number sold by that salesperson in product_keluar
     *    (covers older rows where salesman_id was not saved)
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

        $billNumbers = self::billNumbersForSalesperson($salespersonId);

        return $query->where(function ($q) use ($salespersonId, $billNumbers) {
            $q->where('salesman_id', $salespersonId);

            if (!empty($billNumbers)) {
                $q->orWhereIn('bill_number', $billNumbers);
            }
        });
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

    /**
     * Customers sold by more than one salesperson (for investigation).
     * Returns rows: customer_id, customer_name, salesperson_count, salesperson_names
     *
     * @return \Illuminate\Support\Collection
     */
    public static function customersSharedAcrossSalespersons()
    {
        return DB::table('product_keluar as pk')
            ->join('customers as c', 'c.id', '=', 'pk.customer_id')
            ->join('users as u', 'u.id', '=', 'pk.user_id')
            ->whereNotNull('pk.customer_id')
            ->whereNotNull('pk.user_id')
            ->groupBy('pk.customer_id', 'c.nama')
            ->havingRaw('COUNT(DISTINCT pk.user_id) > 1')
            ->orderBy('c.nama')
            ->selectRaw('pk.customer_id, c.nama as customer_name, COUNT(DISTINCT pk.user_id) as salesperson_count, GROUP_CONCAT(DISTINCT u.name ORDER BY u.name SEPARATOR ", ") as salesperson_names')
            ->get();
    }
}
