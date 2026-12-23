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

            \DB::table('account_ledgers')
                ->where('id', $row->id)
                ->update(['balance_after' => $balance]);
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

        $paymentId = ($paymentId === '' || $paymentId === 'cash') ? null : $paymentId;

        $row = AccountLedger::create([
            'payment_id' => $paymentId,
            'type' => $type,
            'amount' => $amount,
            'balance_after' => 0,
            'to_whom' => $extra['to_whom'] ?? null,
            'description' => $extra['description'] ?? null,
            'reference' => $extra['reference'] ?? null,
            'source' => $extra['source'] ?? 'manual',
            'source_id' => $extra['source_id'] ?? null,
            'transaction_date' => $extra['transaction_date'] ?? date('Y-m-d'),
            'created_by' => $extra['created_by'] ?? (Auth::id() ?: null),
        ]);

        // Recalculate all balances in date order (fixes backdated IN/OUT)
        self::rebuild($paymentId);

        return $row;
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

    /** Update one entry, then rebuild balances. */
    public static function updateEntry($id, array $data)
    {
        $row = AccountLedger::find($id);
        if (!$row) {
            return ['error' => 'Entry not found.'];
        }

        $amount = abs((float) ($data['amount'] ?? $row->amount));
        if ($amount <= 0 && $row->type !== 'opening') {
            return ['error' => 'Amount must be greater than 0.'];
        }

        \DB::table('account_ledgers')->where('id', $row->id)->update([
            'amount' => $amount,
            'to_whom' => array_key_exists('to_whom', $data) ? $data['to_whom'] : $row->to_whom,
            'description' => array_key_exists('description', $data) ? $data['description'] : $row->description,
            'transaction_date' => $data['transaction_date'] ?? $row->transaction_date,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        self::rebuild($row->payment_id);

        return ['error' => null];
    }

    /** Delete one entry, then rebuild balances. */
    public static function deleteEntry($id)
    {
        $row = AccountLedger::find($id);
        if (!$row) {
            return ['error' => 'Entry not found.'];
        }

        $paymentId = $row->payment_id;
        \DB::table('account_ledgers')->where('id', $id)->delete();
        self::rebuild($paymentId);

        return ['error' => null];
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

    /**
     * Attach customer name as from_whom for Bill / Ledger payment rows.
     * Clears to_whom on those rows so "To whom" stays for money-out only.
     */
    public static function attachCustomerNames($rows)
    {
        if ($rows->isEmpty()) {
            return $rows;
        }

        $pendingIds = $rows
            ->where('source', 'pending_order')
            ->pluck('source_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $ledgerIds = $rows
            ->where('source', 'ledger')
            ->pluck('source_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $pendingNames = [];
        if (!empty($pendingIds)) {
            $pendingNames = PendingOrder::with('customer')
                ->whereIn('id', $pendingIds)
                ->get()
                ->mapWithKeys(function ($order) {
                    return [$order->id => $order->customer ? $order->customer->nama : null];
                })
                ->all();
        }

        $ledgerNames = [];
        if (!empty($ledgerIds)) {
            $ledgerNames = \App\Ledger::with('customer')
                ->whereIn('id', $ledgerIds)
                ->get()
                ->mapWithKeys(function ($ledger) {
                    return [$ledger->id => $ledger->customer ? $ledger->customer->nama : null];
                })
                ->all();
        }

        foreach ($rows as $row) {
            $row->from_whom = null;

            if ($row->source === 'pending_order' || $row->source === 'ledger') {
                $name = null;
                if ($row->source === 'pending_order' && isset($pendingNames[$row->source_id])) {
                    $name = $pendingNames[$row->source_id];
                } elseif ($row->source === 'ledger' && isset($ledgerNames[$row->source_id])) {
                    $name = $ledgerNames[$row->source_id];
                }

                // Fallback if an older sync stored the customer in to_whom
                if (!$name && trim((string) $row->to_whom) !== '') {
                    $name = $row->to_whom;
                }

                $row->from_whom = $name;

                // Keep "To whom" empty for bill/ledger IN rows
                if (trim((string) $row->to_whom) !== '') {
                    \DB::table('account_ledgers')
                        ->where('id', $row->id)
                        ->update(['to_whom' => null]);
                    $row->to_whom = null;
                }
            }
        }

        return $rows;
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
