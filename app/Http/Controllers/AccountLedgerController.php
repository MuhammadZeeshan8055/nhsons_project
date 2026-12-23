<?php

namespace App\Http\Controllers;

use App\AccountLedger;
use App\Supplier;
use App\SupplierLedger;
use App\Helpers\AccountLedgerHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountLedgerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** List all accounts + optional history for one account. */
    public function index(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(401, 'Unauthorized');
        }

        $accounts = AccountLedgerHelper::accountList();
        $selectedKey = $request->input('account', 'cash');

        $paymentId = ($selectedKey === 'cash' || $selectedKey === '')
            ? null
            : (int) $selectedKey;

        $selected = null;
        foreach ($accounts as $account) {
            if ((string) $account['key'] === (string) $selectedKey) {
                $selected = $account;
                break;
            }
        }
        if (!$selected) {
            $selected = $accounts[0];
            $paymentId = null;
            $selectedKey = 'cash';
        }

        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $name = trim((string) $request->input('name', ''));

        $query = AccountLedger::forAccount($paymentId);

        if ($dateFrom) {
            $query->whereDate('transaction_date', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('transaction_date', '<=', $dateTo);
        }
        if ($name !== '') {
            $like = '%' . $name . '%';
            $query->where(function ($q) use ($like) {
                $q->where('to_whom', 'like', $like)
                    ->orWhere('description', 'like', $like)
                    ->orWhere('reference', 'like', $like)
                    // Match customer on older Bill / Ledger rows before to_whom was filled
                    ->orWhere(function ($q2) use ($like) {
                        $q2->where('source', 'pending_order')
                            ->whereIn('source_id', function ($sub) use ($like) {
                                $sub->select('pending_orders.id')
                                    ->from('pending_orders')
                                    ->join('customers', 'customers.id', '=', 'pending_orders.customer_id')
                                    ->where('customers.nama', 'like', $like);
                            });
                    })
                    ->orWhere(function ($q2) use ($like) {
                        $q2->where('source', 'ledger')
                            ->whereIn('source_id', function ($sub) use ($like) {
                                $sub->select('ledgers.id')
                                    ->from('ledgers')
                                    ->join('customers', 'customers.id', '=', 'ledgers.customer_id')
                                    ->where('customers.nama', 'like', $like);
                            });
                    });
            });
        }

        $history = $query
            ->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        // Attach customer name as "From whom" for Bill / Ledger payment rows
        AccountLedgerHelper::attachCustomerNames($history);

        $suppliers = Supplier::orderBy('nama', 'ASC')->pluck('nama', 'id');

        return view('account_ledgers.index', compact(
            'accounts',
            'selected',
            'selectedKey',
            'paymentId',
            'history',
            'dateFrom',
            'dateTo',
            'name',
            'suppliers'
        ));
    }

    /** Set starting balance (once). */
    public function opening(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(401, 'Unauthorized');
        }

        $request->validate([
            'account' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
        ]);

        $paymentId = $this->paymentIdFromKey($request->input('account'));
        $result = AccountLedgerHelper::setOpening(
            $paymentId,
            $request->input('amount'),
            $request->input('transaction_date')
        );

        if (!empty($result['error'])) {
            return redirect()
                ->route('account-ledgers.index', ['account' => $request->input('account')])
                ->with('error', $result['error']);
        }

        return redirect()
            ->route('account-ledgers.index', ['account' => $request->input('account')])
            ->with('success', 'Starting balance saved.');
    }

    /** Money out / transfer to someone. */
    public function out(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(401, 'Unauthorized');
        }

        $request->validate([
            'account' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'to_whom' => 'nullable|string|max:150',
            'supplier_id' => 'nullable|integer',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        $paymentId = $this->paymentIdFromKey($request->input('account'));
        $supplierId = $request->input('supplier_id');
        $toWhom = trim((string) $request->input('to_whom'));

        // If supplier chosen, use supplier name when "to whom" is empty
        if ($supplierId) {
            $supplier = Supplier::find($supplierId);
            if ($supplier && $toWhom === '') {
                $toWhom = $supplier->nama;
            }
        }

        if ($toWhom === '') {
            return redirect()
                ->route('account-ledgers.index', ['account' => $request->input('account')])
                ->with('error', 'Please enter a name or choose a supplier.');
        }

        AccountLedgerHelper::addOut(
            $paymentId,
            $request->input('amount'),
            $toWhom,
            $request->input('transaction_date'),
            $request->input('description')
        );

        // Also reduce supplier remaining balance
        if ($supplierId) {
            SupplierLedger::create([
                'supplier_id' => $supplierId,
                'bill_number' => null,
                'bill_amount' => 0,
                'amount_paid' => $request->input('amount'),
                'payment_account' => $paymentId,
                'description' => $request->input('description') ?: ('Payment from account'),
                'transaction_date' => $request->input('transaction_date'),
            ]);
        }

        return redirect()
            ->route('account-ledgers.index', ['account' => $request->input('account')])
            ->with('success', 'Payment out saved.');
    }

    /** Optional manual money in. */
    public function in(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(401, 'Unauthorized');
        }

        $request->validate([
            'account' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:255',
        ]);

        $paymentId = $this->paymentIdFromKey($request->input('account'));

        AccountLedgerHelper::addIn(
            $paymentId,
            $request->input('amount'),
            $request->input('transaction_date'),
            $request->input('description')
        );

        return redirect()
            ->route('account-ledgers.index', ['account' => $request->input('account')])
            ->with('success', 'Payment in saved.');
    }

    /** Edit an existing entry. */
    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(401, 'Unauthorized');
        }

        $row = AccountLedger::findOrFail($id);

        $rules = [
            'account' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:255',
            'to_whom' => 'nullable|string|max:150',
        ];

        if ($row->type === 'out') {
            $rules['amount'] = 'required|numeric|min:0.01';
            $rules['to_whom'] = 'required|string|max:150';
        } elseif ($row->type === 'in') {
            $rules['amount'] = 'required|numeric|min:0.01';
        }

        $request->validate($rules);

        $result = AccountLedgerHelper::updateEntry($id, [
            'amount' => $request->input('amount'),
            'to_whom' => $request->input('to_whom'),
            'description' => $request->input('description'),
            'transaction_date' => $request->input('transaction_date'),
        ]);

        if (!empty($result['error'])) {
            return redirect()
                ->route('account-ledgers.index', ['account' => $request->input('account')])
                ->with('error', $result['error']);
        }

        return redirect()
            ->route('account-ledgers.index', ['account' => $request->input('account')])
            ->with('success', 'Entry updated.');
    }

    /** Delete an entry. */
    public function destroy(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(401, 'Unauthorized');
        }

        $account = $request->input('account', 'cash');
        $result = AccountLedgerHelper::deleteEntry($id);

        if (!empty($result['error'])) {
            return redirect()
                ->route('account-ledgers.index', ['account' => $account])
                ->with('error', $result['error']);
        }

        return redirect()
            ->route('account-ledgers.index', ['account' => $account])
            ->with('success', 'Entry deleted.');
    }

    protected function paymentIdFromKey($key)
    {
        if ($key === 'cash' || $key === '' || $key === null) {
            return null;
        }
        return (int) $key;
    }
}
