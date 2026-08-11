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
        ];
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

        $needsAccount = in_array($method, ['easypaisa', 'jazzcash', 'bank_account'], true);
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

        return [
            'error' => null,
            'payment_method' => $method,
            'payment_account' => $accountId,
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
}
