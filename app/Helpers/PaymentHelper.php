<?php

namespace App\Helpers;

use App\Payment;

class PaymentHelper
{
    public static function paymentOptions()
    {
        $methods = [
            ['id' => 'cash', 'label' => 'Cash', 'needs_account' => false],
            ['id' => 'easypaisa', 'label' => 'EasyPaisa', 'needs_account' => true],
            ['id' => 'jazzcash', 'label' => 'JazzCash', 'needs_account' => true],
            ['id' => 'bank_account', 'label' => 'Bank Account', 'needs_account' => true],
        ];

        $accounts = [
            'easypaisa' => [],
            'jazzcash' => [],
            'bank_account' => [],
        ];

        $rows = Payment::active()
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        foreach ($rows as $row) {
            if (!isset($accounts[$row->method])) {
                continue;
            }

            $accounts[$row->method][] = [
                'id' => (string) $row->id,
                'label' => $row->account_no ?: $row->name,
                'sub' => $row->account_no ? $row->name : null,
            ];
        }

        return [
            'methods' => $methods,
            'accounts' => $accounts,
        ];
    }

    public static function methodLabels()
    {
        return [
            'cash' => 'Cash',
            'easypaisa' => 'EasyPaisa',
            'jazzcash' => 'JazzCash',
            'bank_account' => 'Bank Account',
            'discount' => 'Discount',
            'return' => 'Return',
        ];
    }

    public static function isDiscountMethod($method)
    {
        return trim((string) $method) === 'discount';
    }

    public static function isReturnMethod($method)
    {
        return trim((string) $method) === 'return';
    }

    /** Discount / return — reduces due but is not received money. */
    public static function isAdjustMethod($method)
    {
        $method = trim((string) $method);
        return $method === 'discount' || $method === 'return';
    }

    public static function methodNeedsAccount($method)
    {
        return in_array(trim((string) $method), ['easypaisa', 'jazzcash', 'bank_account'], true);
    }

    public static function allowedPaymentMethods($includeAdjust = false)
    {
        $methods = ['cash', 'easypaisa', 'jazzcash', 'bank_account'];
        if ($includeAdjust) {
            $methods[] = 'discount';
            $methods[] = 'return';
        }
        return $methods;
    }

    /**
     * Validate a single payment method + account.
     *
     * @return array ['error' => string|null, 'payment_method' => ?string, 'payment_account' => ?int]
     */
    public static function validateSinglePayment($method, $accountId, $amountPaid)
    {
        $amountPaid = (float) $amountPaid;
        $method = trim((string) $method);
        $accountId = ($accountId === '' || $accountId === null) ? null : (int) $accountId;

        if ($amountPaid <= 0) {
            return ['error' => null, 'payment_method' => null, 'payment_account' => null];
        }

        if ($method === '') {
            return ['error' => 'Please select how payment was received.', 'payment_method' => null, 'payment_account' => null];
        }

        $needsAccount = self::methodNeedsAccount($method);
        if ($needsAccount) {
            if (!$accountId) {
                return ['error' => 'Please select the account that received the payment.', 'payment_method' => null, 'payment_account' => null];
            }
            $payment = Payment::active()->find($accountId);
            if (!$payment || $payment->method !== $method) {
                return ['error' => 'Selected payment account is invalid.', 'payment_method' => null, 'payment_account' => null];
            }
        } else {
            $accountId = null;
        }

        $allowed = self::allowedPaymentMethods(true);
        if (!in_array($method, $allowed, true)) {
            return ['error' => 'Invalid payment method.', 'payment_method' => null, 'payment_account' => null];
        }

        return [
            'error' => null,
            'payment_method' => $method,
            'payment_account' => $accountId,
        ];
    }

    /**
     * Parse pay_method[] / pay_account[] / pay_amount[] into validated splits.
     *
     * @return array ['error' => string|null, 'splits' => array, 'total_paid' => float]
     */
    public static function validatePaymentSplits($methods, $accounts, $amounts)
    {
        if (!is_array($methods)) {
            $methods = [];
        }
        if (!is_array($accounts)) {
            $accounts = [];
        }
        if (!is_array($amounts)) {
            $amounts = [];
        }

        $splits = [];
        $totalPaid = 0;
        $count = max(count($methods), count($amounts));

        for ($i = 0; $i < $count; $i++) {
            $method = isset($methods[$i]) ? trim((string) $methods[$i]) : '';
            $amountRaw = isset($amounts[$i]) ? $amounts[$i] : '';
            $amount = is_numeric($amountRaw) ? (float) $amountRaw : 0;
            $accountRaw = isset($accounts[$i]) ? $accounts[$i] : null;
            $accountId = ($accountRaw === '' || $accountRaw === null) ? null : (int) $accountRaw;

            if ($method === '' && $amount <= 0) {
                continue;
            }

            if ($method === '') {
                return ['error' => 'Please select a payment method for each payment line.', 'splits' => [], 'total_paid' => 0];
            }

            if ($amount <= 0) {
                return ['error' => 'Each payment line must have an amount greater than 0.', 'splits' => [], 'total_paid' => 0];
            }

            $allowed = self::allowedPaymentMethods(true);
            if (!in_array($method, $allowed, true)) {
                return ['error' => 'Invalid payment method.', 'splits' => [], 'total_paid' => 0];
            }

            $needsAccount = self::methodNeedsAccount($method);
            if ($needsAccount) {
                if (!$accountId) {
                    return ['error' => 'Please select the account for each non-cash payment.', 'splits' => [], 'total_paid' => 0];
                }
                $payment = Payment::active()->find($accountId);
                if (!$payment || $payment->method !== $method) {
                    return ['error' => 'Selected payment account is invalid.', 'splits' => [], 'total_paid' => 0];
                }
            } else {
                $accountId = null;
            }

            $splits[] = [
                'payment_method' => $method,
                'payment_account' => $accountId,
                'amount' => round($amount, 2),
            ];
            $totalPaid += $amount;
        }

        return [
            'error' => null,
            'splits' => $splits,
            'total_paid' => round($totalPaid, 2),
        ];
    }

    public static function formatPaymentLabel($method, $accountId, $paymentsById = null)
    {
        if (!$method) {
            return '';
        }

        $methodLabels = self::methodLabels();
        $methodLabel = $methodLabels[$method] ?? ucfirst(str_replace('_', ' ', $method));

        if ($method === 'cash' || !$accountId) {
            return $methodLabel;
        }

        $accountLabel = 'Account #' . $accountId;
        if ($paymentsById) {
            $payment = is_array($paymentsById)
                ? ($paymentsById[$accountId] ?? null)
                : ($paymentsById->get($accountId) ?? null);
            if ($payment) {
                $accountLabel = $payment->displayLabel();
            }
        }

        return $methodLabel . ' → ' . $accountLabel;
    }

    /**
     * Prefer split rows; fall back to legacy single payment fields on the parent.
     */
    public static function splitsForLedger($ledger, $paymentsById = null)
    {
        $splits = $ledger->relationLoaded('paymentSplits')
            ? $ledger->paymentSplits
            : $ledger->paymentSplits()->get();

        if ($splits->isNotEmpty()) {
            return $splits->map(function ($split) {
                return (object) [
                    'payment_method' => $split->payment_method,
                    'payment_account' => $split->payment_account,
                    'amount' => (float) $split->amount,
                ];
            });
        }

        if ($ledger->payment_method && (float) $ledger->amount_paid > 0) {
            return collect([(object) [
                'payment_method' => $ledger->payment_method,
                'payment_account' => $ledger->payment_account,
                'amount' => (float) $ledger->amount_paid,
            ]]);
        }

        return collect();
    }

    public static function formatPaymentSplitsLabel($ledger, $paymentsById = null)
    {
        $splits = self::splitsForLedger($ledger, $paymentsById);
        if ($splits->isEmpty()) {
            return '';
        }

        $showAmounts = $splits->count() > 1;

        return $splits->map(function ($split) use ($paymentsById, $showAmounts) {
            $label = self::formatPaymentLabel(
                $split->payment_method,
                $split->payment_account,
                $paymentsById
            );
            if ($showAmounts) {
                $label .= ' (' . number_format((float) $split->amount, 2) . ')';
            }
            return $label;
        })->implode(' + ');
    }
}
