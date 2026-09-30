<?php

namespace App\Helpers;

use App\AccountLedger;
use App\Payment;
use App\PendingOrder;
use Illuminate\Support\Facades\Auth;

/**
 * Simple cash book per account (Cash + Payment Options).
 *
 * payment_id = null  → Cash
 * payment_id = id    → that EasyPaisa / JazzCash / Bank row
 */
class AccountLedgerHelper
{
    /** Current balance for one account. */
    public static function balance($paymentId)
    {
        $row = AccountLedger::forAccount($paymentId)
            ->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        return $row ? (float) $row->balance_after : 0.0;
    }

    /** Recalculate running balance for one account (keeps history correct after edits). */
    public static function rebuild($paymentId)
    {
        $balance = 0.0;
        $rows = AccountLedger::forAccount($paymentId)
            ->orderBy('transaction_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        foreach ($rows as $row) {
            if ($row->type === 'out') {
                $balance -= (float) $row->amount;
            } else {
                $balance += (float) $row->amount;
            }
            $row->balance_after = $balance;
            $row->save();
        }

        return $balance;
    }

    /**
     * Add one row. Types: opening | in | out
     *
     * @param  int|null  $paymentId  null = Cash
     */
    public static function add($paymentId, $type, $amount, array $extra = [])
    {
        $amount = abs((float) $amount);
        if ($amount <= 0) {
            return null;
        }

        $balance = self::balance($paymentId);
        if ($type === 'out') {
            $balance -= $amount;
        } else {
            $balance += $amount;
        }

        return AccountLedger::create([
            'payment_id' => ($paymentId === '' || $paymentId === 'cash') ? null : $paymentId,
            'type' => $type,
            'amount' => $amount,
            'balance_after' => $balance,
            'to_whom' => $extra['to_whom'] ?? null,
            'description' => $extra['description'] ?? null,
            'reference' => $extra['reference'] ?? null,
            'source' => $extra['source'] ?? 'manual',
            'source_id' => $extra['source_id'] ?? null,
            'transaction_date' => $extra['transaction_date'] ?? date('Y-m-d'),
            'created_by' => $extra['created_by'] ?? (Auth::id() ?: null),
        ]);
    }

    /** Starting balance — only once per account. */
    public static function setOpening($paymentId, $amount, $date = null)
    {
        if (AccountLedger::forAccount($paymentId)->exists()) {
            return ['error' => 'Starting balance already set for this account.'];
        }

        self::add($paymentId, 'opening', $amount, [
            'description' => 'Starting balance',
            'source' => 'manual',
            'transaction_date' => $date ?: date('Y-m-d'),
        ]);

        return ['error' => null];
    }

    /** Manual / transfer out. */
    public static function addOut($paymentId, $amount, $toWhom, $date = null, $description = null)
    {
        return self::add($paymentId, 'out', $amount, [
            'to_whom' => $toWhom,
            'description' => $description,
            'source' => 'manual',
            'transaction_date' => $date ?: date('Y-m-d'),
        ]);
    }

    /** Manual top-up in. */
    public static function addIn($paymentId, $amount, $date = null, $description = null)
    {
        return self::add($paymentId, 'in', $amount, [
            'description' => $description ?: 'Manual in',
            'source' => 'manual',
            'transaction_date' => $date ?: date('Y-m-d'),
        ]);
    }

    /**
     * Map payment method + account → payment_id (null = Cash).
     * Returns false if we should skip (no money / no method).
     */
    public static function resolvePaymentId($method, $accountId)
    {
        $method = trim((string) $method);
        if ($method === '' || PaymentHelper::isAdjustMethod($method)) {
            return false;
        }
        if ($method === 'cash') {
            return null;
        }
        $accountId = $accountId ? (int) $accountId : null;
        if (!$accountId) {
            return false;
        }
        return $accountId;
    }

    /**
     * Replace all auto-IN rows for a pending order with its current payment splits.
     * Call after syncPaymentSplits (store / update / approve).
     */
    public static function syncFromPendingOrder(PendingOrder $order)
    {
        $oldRows = AccountLedger::where('source', 'pending_order')
            ->where('source_id', $order->id)
            ->get();

        $touched = [];
        foreach ($oldRows as $row) {
            $touched[] = $row->payment_id;
        }

        AccountLedger::where('source', 'pending_order')
            ->where('source_id', $order->id)
            ->delete();

        $order->load('paymentSplits');
        $splits = $order->paymentSplits;

        if ($splits->isEmpty() && $order->payment_method && (float) $order->total_paid > 0) {
            $splits = collect([(object) [
                'payment_method' => $order->payment_method,
                'payment_account' => $order->payment_account,
                'amount' => $order->total_paid,
            ]]);
        }

        foreach ($splits as $split) {
            $amount = (float) $split->amount;
            if ($amount <= 0) {
                continue;
            }

            $paymentId = self::resolvePaymentId($split->payment_method, $split->payment_account);
            if ($paymentId === false) {
                continue;
            }

            AccountLedger::create([
                'payment_id' => $paymentId,
                'type' => 'in',
                'amount' => $amount,
                'balance_after' => 0, // fixed by rebuild
                'description' => 'Bill payment ' . $order->bill_number,
                'reference' => $order->bill_number,
                'source' => 'pending_order',
                'source_id' => $order->id,
                'transaction_date' => $order->tanggal ?: date('Y-m-d'),
                'created_by' => Auth::id() ?: null,
            ]);

            $touched[] = $paymentId;
        }

        foreach (array_unique($touched, SORT_REGULAR) as $paymentId) {
            self::rebuild($paymentId);
        }
    }

    /** Auto IN when a ledger collection is saved (supports split payments). */
    public static function syncFromLedger($ledger)
    {
        $oldRows = AccountLedger::where('source', 'ledger')
            ->where('source_id', $ledger->id)
            ->get();

        $touched = [];
        foreach ($oldRows as $row) {
            $touched[] = $row->payment_id;
        }

        AccountLedger::where('source', 'ledger')
            ->where('source_id', $ledger->id)
            ->delete();

        $ledger->load('paymentSplits');
        $splits = PaymentHelper::splitsForLedger($ledger);

        foreach ($splits as $split) {
            $amount = (float) $split->amount;
            if ($amount <= 0) {
                continue;
            }

            $paymentId = self::resolvePaymentId($split->payment_method, $split->payment_account);
            if ($paymentId === false) {
                continue;
            }

            AccountLedger::create([
                'payment_id' => $paymentId,
                'type' => 'in',
                'amount' => $amount,
                'balance_after' => 0,
                'description' => $ledger->description
                    ? $ledger->description
                    : ('Ledger payment #' . $ledger->id),
                'reference' => $ledger->bill_number ?: null,
                'source' => 'ledger',
                'source_id' => $ledger->id,
                'transaction_date' => $ledger->transaction_date ?: date('Y-m-d'),
                'created_by' => Auth::id() ?: null,
            ]);

            $touched[] = $paymentId;
        }

        foreach (array_unique($touched, SORT_REGULAR) as $paymentId) {
            self::rebuild($paymentId);
        }
    }

    /** Cash + all payment option accounts with balances (for the list page). */
    public static function accountList()
    {
        $list = [];

        $list[] = [
            'payment_id' => null,
            'key' => 'cash',
            'label' => 'Cash',
            'method' => 'cash',
            'balance' => self::balance(null),
            'has_opening' => AccountLedger::forAccount(null)->exists(),
        ];

        $payments = Payment::orderBy('method')->orderBy('sort_order')->orderBy('id')->get();
        foreach ($payments as $p) {
            $list[] = [
                'payment_id' => $p->id,
                'key' => (string) $p->id,
                'label' => $p->displayLabel(),
                'method' => $p->method,
                'balance' => self::balance($p->id),
                'has_opening' => AccountLedger::forAccount($p->id)->exists(),
            ];
        }

        return $list;
    }

    public static function methodLabel($method)
    {
        $labels = PaymentHelper::methodLabels();
        return $labels[$method] ?? ucfirst(str_replace('_', ' ', (string) $method));
    }
}
