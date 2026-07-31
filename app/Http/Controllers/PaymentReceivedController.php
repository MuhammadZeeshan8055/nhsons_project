<?php

namespace App\Http\Controllers;

use App\Payment;
use App\PendingOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentReceivedController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(401, 'Unauthorized');
        }

        $period = $request->input('period', 'today');
        $method = $request->input('method', '');
        $from = $request->input('from');
        $to = $request->input('to');

        list($dateFrom, $dateTo, $period) = $this->resolveDateRange($period, $from, $to);

        $query = PendingOrder::with(['customer', 'user', 'paymentSplits'])
            ->where('total_paid', '>', 0)
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('tanggal', '>=', $dateFrom)
            ->whereDate('tanggal', '<=', $dateTo)
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc');

        $orders = $query->get();
        $paymentsById = Payment::all()->keyBy('id');

        $methodLabels = [
            'cash' => 'Cash',
            'easypaisa' => 'EasyPaisa',
            'jazzcash' => 'JazzCash',
            'bank_account' => 'Bank Account',
        ];

        $summaryMap = [];
        $details = [];

        foreach ($orders as $order) {
            $splits = $order->paymentSplits;
            if ($splits->isEmpty() && $order->payment_method) {
                $splits = collect([(object) [
                    'payment_method' => $order->payment_method,
                    'payment_account' => $order->payment_account,
                    'amount' => $order->total_paid,
                ]]);
            }

            foreach ($splits as $split) {
                $paymentMethod = $split->payment_method;
                if ($method !== '' && $method !== null && $paymentMethod !== $method) {
                    continue;
                }

                $accountId = $split->payment_account;
                $groupKey = $paymentMethod === 'cash'
                    ? 'cash'
                    : $paymentMethod . ':' . ($accountId ?: 'none');

                $accountLabel = 'Cash';
                if ($paymentMethod !== 'cash') {
                    $payment = $accountId && isset($paymentsById[$accountId])
                        ? $paymentsById[$accountId]
                        : null;
                    $accountLabel = $payment
                        ? $payment->displayLabel()
                        : ('Account #' . ($accountId ?: '—'));
                }

                $methodLabel = isset($methodLabels[$paymentMethod])
                    ? $methodLabels[$paymentMethod]
                    : ucfirst(str_replace('_', ' ', $paymentMethod));

                if (!isset($summaryMap[$groupKey])) {
                    $summaryMap[$groupKey] = [
                        'method' => $paymentMethod,
                        'method_label' => $methodLabel,
                        'account_label' => $accountLabel,
                        'orders_count' => 0,
                        'total_received' => 0,
                    ];
                }

                $summaryMap[$groupKey]['orders_count']++;
                $summaryMap[$groupKey]['total_received'] += (float) $split->amount;

                $details[] = [
                    'bill_number' => $order->bill_number,
                    'tanggal' => $order->tanggal,
                    'customer' => optional($order->customer)->nama,
                    'salesperson' => optional($order->user)->name,
                    'status' => $order->status,
                    'method_label' => $methodLabel,
                    'account_label' => $accountLabel,
                    'total_paid' => (float) $split->amount,
                ];
            }
        }

        $summary = array_values($summaryMap);
        usort($summary, function ($a, $b) {
            if ($a['method'] === $b['method']) {
                return strcmp($a['account_label'], $b['account_label']);
            }
            return strcmp($a['method'], $b['method']);
        });

        $grandTotal = array_sum(array_map(function ($row) {
            return $row['total_received'];
        }, $summary));

        $methods = [
            '' => 'All methods',
            'cash' => 'Cash',
            'easypaisa' => 'EasyPaisa',
            'jazzcash' => 'JazzCash',
            'bank_account' => 'Bank Account',
        ];

        return view('payments.received', compact(
            'summary',
            'details',
            'grandTotal',
            'period',
            'method',
            'methods',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * @return array [dateFrom, dateTo, period]
     */
    protected function resolveDateRange($period, $from, $to)
    {
        $today = Carbon::today();

        if ($period === 'yesterday') {
            $day = $today->copy()->subDay();
            return [$day->toDateString(), $day->toDateString(), 'yesterday'];
        }

        if ($period === 'custom' && $from && $to) {
            $fromDate = Carbon::parse($from)->toDateString();
            $toDate = Carbon::parse($to)->toDateString();
            if ($fromDate > $toDate) {
                $tmp = $fromDate;
                $fromDate = $toDate;
                $toDate = $tmp;
            }
            return [$fromDate, $toDate, 'custom'];
        }

        return [$today->toDateString(), $today->toDateString(), 'today'];
    }
}
