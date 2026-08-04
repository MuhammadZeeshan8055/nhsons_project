<?php

namespace App\Helpers;

use App\PendingOrder;
use App\Product_Keluar;
use App\User;

class BillNumberHelper
{
    /**
     * Next bill for user: "Muhammad Ali" → MA101, MA102, ...
     */
    public static function nextForUser($userId)
    {
        $user = User::find($userId);
        if (!$user) {
            return null;
        }

        $parts = preg_split('/\s+/', trim($user->name));
        $prefix = strtoupper(substr($parts[0], 0, 1));
        if (!empty($parts[1])) {
            $prefix .= strtoupper(substr($parts[1], 0, 1));
        }

        $bills = Product_Keluar::where('bill_number', 'like', $prefix . '%')
            ->pluck('bill_number')
            ->merge(PendingOrder::where('bill_number', 'like', $prefix . '%')->pluck('bill_number'))
            ->unique();

        $next = 101;
        foreach ($bills as $bill) {
            $num = (int) substr($bill, strlen($prefix));
            if ($num >= $next) {
                $next = $num + 1;
            }
        }

        return $prefix . $next;
    }
}
