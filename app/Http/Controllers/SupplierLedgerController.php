<?php

namespace App\Http\Controllers;

use App\Supplier;
use App\SupplierLedger;
use App\Helpers\AccountLedgerHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierLedgerController extends Controller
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

        $suppliers = Supplier::orderBy('nama', 'ASC')->pluck('nama', 'id');
        $supplierId = $request->input('supplier_id');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $entries = collect();
        $due = 0;

        if ($supplierId) {
            $query = SupplierLedger::with('paymentAccount')
                ->where('supplier_id', $supplierId)
                ->orderBy('transaction_date', 'asc')
                ->orderBy('id', 'asc');

            if ($dateFrom) {
                $query->whereDate('transaction_date', '>=', $dateFrom);
            }
            if ($dateTo) {
                $query->whereDate('transaction_date', '<=', $dateTo);
            }

            $entries = $query->get();

            // Calculate remaining in date order (oldest → newest)
            $running = 0;
            foreach ($entries as $row) {
                $running += $row->bill_amount - $row->amount_paid;
                $row->remaining = $running;
            }

            $due = $running;

            // Show latest on top
            $entries = $entries->sortByDesc('id')->values();
        }

        $accounts = AccountLedgerHelper::accountList();

        return view('supplier_ledgers.index', compact(
            'suppliers',
            'supplierId',
            'dateFrom',
            'dateTo',
            'entries',
            'due',
            'accounts'
        ));
    }

    /** Opening balance = amount already owed to this supplier. */
    public function opening(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(401, 'Unauthorized');
        }

        $request->validate([
            'supplier_id' => 'required|integer',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
        ]);

        SupplierLedger::create([
            'supplier_id' => $request->supplier_id,
            'bill_number' => null,
            'bill_amount' => $request->amount,
            'amount_paid' => 0,
            'payment_account' => null,
            'description' => 'Opening balance',
            'transaction_date' => $request->transaction_date,
        ]);

        return redirect()
            ->route('supplier-ledgers.index', ['supplier_id' => $request->supplier_id])
            ->with('success', 'Opening balance saved.');
    }

    /** Manual payment to supplier (also deducts from bank if chosen). */
    public function payment(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(401, 'Unauthorized');
        }

        $request->validate([
            'supplier_id' => 'required|integer',
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date',
            'account' => 'nullable|string',
            'description' => 'nullable|string|max:255',
        ]);

        $supplier = Supplier::findOrFail($request->supplier_id);
        $accountKey = $request->input('account', 'cash');
        $paymentId = ($accountKey === 'cash' || $accountKey === '') ? null : (int) $accountKey;

        SupplierLedger::create([
            'supplier_id' => $supplier->id,
            'bill_number' => null,
            'bill_amount' => 0,
            'amount_paid' => $request->amount,
            'payment_account' => $paymentId,
            'description' => $request->description ?: ('Payment to ' . $supplier->nama),
            'transaction_date' => $request->transaction_date,
        ]);

        // Also mark money out from bank/cash
        AccountLedgerHelper::addOut(
            $paymentId,
            $request->amount,
            $supplier->nama,
            $request->transaction_date,
            $request->description ?: ('Supplier payment: ' . $supplier->nama)
        );

        return redirect()
            ->route('supplier-ledgers.index', ['supplier_id' => $supplier->id])
            ->with('success', 'Payment saved.');
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(401, 'Unauthorized');
        }

        $row = SupplierLedger::findOrFail($id);
        $supplierId = $row->supplier_id;
        $row->delete();

        return redirect()
            ->route('supplier-ledgers.index', ['supplier_id' => $supplierId])
            ->with('success', 'Entry deleted.');
    }
}
