<?php

namespace App\Helpers;

use App\PendingOrder;
use App\Product_Keluar;
use App\User;

class BillNumberHelper
{
    public static function nextForUser($userId)
    {
        $user = User::find($userId);
        if (!$user) {
            return null;
        }

        $series = strtoupper(trim((string) $user->bill_series));
        $hasSeries = $series !== '' && preg_match('/^([A-Z]+)(\d+)$/', $series, $m);

        if ($hasSeries) {
            $prefix = $m[1];
            $start = (int) $m[2];
        } else {
            $parts = preg_split('/\s+/', trim($user->name));
            $prefix = strtoupper(substr($parts[0], 0, 1));
            if (!empty($parts[1])) {
                $prefix .= strtoupper(substr($parts[1], 0, 1));
            }
            $start = 101;
        }

        $bills = Product_Keluar::where('user_id', $userId)
            ->where('bill_number', 'like', $prefix . '%')
            ->pluck('bill_number')
            ->merge(PendingOrder::where('user_id', $userId)->where('bill_number', 'like', $prefix . '%')->pluck('bill_number'))
            ->unique();

        $pattern = '/^' . preg_quote($prefix, '/') . '(\d+)$/';
        $nums = [];
        foreach ($bills as $bill) {
            if (preg_match($pattern, $bill, $match)) {
                $num = (int) $match[1];
                if ($num >= $start) {
                    $nums[] = $num;
                }
            }
        }

        sort($nums);
        $nums = array_values(array_unique($nums));

        $next = $start;
        foreach ($nums as $num) {
            if ($num < $next) {
                continue;
            }
            // Bill book in use: skip huge jumps (bad/old numbers outside this book)
            if ($hasSeries && $num > $next + 100) {
                break;
            }
            $next = $num + 1;
        }

        return $prefix . $next;
    }
}
