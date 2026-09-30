<?php

namespace App\Http\Controllers;

use App\Customer;
use App\Helpers\AccountLedgerHelper;
use App\Helpers\LedgerHelper;
use App\Helpers\PaymentHelper;
use App\Ledger;
use App\LedgerPayment;
use App\Payment;
use App\User;
use Illuminate\Http\Request;
use PDF;
use Yajra\DataTables\DataTables;

class LedgerController extends Controller
{
    private function isAdmin()
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    private function isSalesperson()
    {
        return auth()->check() && in_array(auth()->user()->role, ['staff', 'hafiz'], true);
    }

    /** Add Ledger (charge) — Usman & Shoaib only */
    private function canAddLedgerCharge()
    {
        if (!auth()->check()) {
            return false;
        }

        return in_array(auth()->user()->email, [
            'usman.shani@nhsons.com',
            'm.shoaib@nhsons.com',
        ], true);
    }

    public function exportPDF(Request $request)
    {
        if (!$this->isAdmin()) {
            return abort(403, 'Only admin can export ledger PDF');
        }

        $customerId = $request->query('customer_id');
        $salespersonId = $request->query('salesperson_id');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        if (!$customerId) {
            return redirect()->back()->with('error', 'Please select a customer first.');
        }

        $customer = Customer::findOrFail($customerId);

        $query = Ledger::where('customer_id', $customerId);
        LedgerHelper::applySalespersonFilter($query, $salespersonId);
        LedgerHelper::applyDateFilter($query, $dateFrom, $dateTo);

        $ledgerEntries = $query->orderBy('transaction_date', 'asc')->get();

        $runningBalance = 0;
        $ledgerEntriesWithBalance = $ledgerEntries->map(function ($entry) use (&$runningBalance) {
            $runningBalance += $entry->bill_amount - $entry->amount_paid;
            $entry->running_balance = $runningBalance;
            return $entry;
        });

        $totalBillAmount = $ledgerEntries->sum('bill_amount');
        $totalPaidAmount = $ledgerEntries->sum('amount_paid');
        $totalDueAmount = $totalBillAmount - $totalPaidAmount;

        $paidEntries = $ledgerEntries->where('bill_amount', '<=', 'amount_paid')->count();
        $unpaidEntries = $ledgerEntries->where('amount_paid', 0)->count();
        $partialEntries = $ledgerEntries->where('amount_paid', '>', 0)
                                      ->where('amount_paid', '<', 'bill_amount')->count();

        $data = [
            'customer' => $customer,
            'ledgerEntries' => $ledgerEntriesWithBalance,
            'totalBillAmount' => $totalBillAmount,
            'totalPaidAmount' => $totalPaidAmount,
            'totalDueAmount' => $totalDueAmount,
            'paidEntries' => $paidEntries,
            'unpaidEntries' => $unpaidEntries,
            'partialEntries' => $partialEntries,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'generatedDate' => now()->format('Y-m-d H:i:s'),
            'totalEntries' => $ledgerEntries->count()
        ];

        $pdf = PDF::loadView('ledger.pdf_export', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'ledger_' . str_replace(' ', '_', $customer->nama) . '_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->stream($filename);
    }

    public function apiLedger(Request $request)
    {
        $customerId = $request->query('customer_id');
        $salespersonId = $request->query('salesperson_id');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $query = Ledger::with(['customer', 'paymentAccount', 'paymentSplits']);

        if (!empty($customerId)) {
            $query->where('customer_id', $customerId);
        }

        // Bill-wise: only this salesperson's bills / attributed payments
        LedgerHelper::applySalespersonFilter($query, $salespersonId);
        LedgerHelper::applyDateFilter($query, $dateFrom, $dateTo);

        $ledgerEntries = $query->orderBy('transaction_date', 'asc')->get();
        $paymentsById = Payment::all()->keyBy('id');

        // Running balance when a single customer is selected (scoped to filters above)
        if (!empty($customerId)) {
            $runningBalance = 0;
            $ledgerEntriesWithBalance = $ledgerEntries->map(function ($entry) use (&$runningBalance) {
                $runningBalance += $entry->bill_amount - $entry->amount_paid;
                $entry->running_balance = $runningBalance;
                return $entry;
            });
        } else {
            $ledgerEntriesWithBalance = $ledgerEntries->map(function ($entry) {
                $entry->running_balance = $entry->bill_amount - $entry->amount_paid;
                return $entry;
            });
        }

        return Datatables::of($ledgerEntriesWithBalance)
            ->addColumn('customer_name', function ($ledger) {
                return $ledger->customer ? $ledger->customer->nama : '-';
            })
            ->editColumn('bill_amount', function ($ledger) {
                return number_format($ledger->bill_amount, 2);
            })
            ->editColumn('amount_paid', function ($ledger) {
                return number_format($ledger->amount_paid, 2);
            })
            ->addColumn('balance', function ($ledger) {
                return '<span style="color: ' . ($ledger->running_balance > 0 ? '#dc3545' : '#28a745') . '">' .
                       number_format($ledger->running_balance, 2) . '</span>';
            })
            ->addColumn('description', function ($ledger) use ($paymentsById) {
                $text = $ledger->description ? $ledger->description : '-';
                if ($ledger->amount_paid > 0) {
                    $paymentLabel = PaymentHelper::formatPaymentSplitsLabel($ledger, $paymentsById);
                    if ($paymentLabel !== '') {
                        $text .= '<br><small class="text-muted">' . e($paymentLabel) . '</small>';
                    }
                }
                return $text;
            })
            ->editColumn('transaction_date', function ($ledger) {
                return date('Y-m-d', strtotime($ledger->transaction_date));
            })
            ->addColumn('action', function ($ledger) {
                if (!$this->isAdmin()) {
                    return '';
                }

                return '<a onclick="editForm(' . $ledger->id . ')" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-edit"></i> Edit</a> ' .
                    '<a onclick="deleteData(' . $ledger->id . ')" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i> Delete</a>';
            })
            ->rawColumns(['action', 'balance', 'description'])
            ->make(true);
    }

    public function getCustomerSummary($customerId)
    {
        $customer = Customer::findOrFail($customerId);
        $ledgerEntries = Ledger::where('customer_id', $customerId)->get();

        $summary = [
            'customer' => $customer,
            'total_bills' => $ledgerEntries->count(),
            'total_bill_amount' => $ledgerEntries->sum('bill_amount'),
            'total_paid_amount' => $ledgerEntries->sum('amount_paid'),
            'total_due_amount' => $ledgerEntries->sum('bill_amount') - $ledgerEntries->sum('amount_paid'),
            'last_transaction' => $ledgerEntries->sortByDesc('transaction_date')->first()
        ];

        return response()->json($summary);
    }

    public function index(Request $request)
    {
        $isSalesperson = $this->isSalesperson();
        $salespersonId = $isSalesperson ? null : $request->query('salesperson_id');
        $customerId = $request->query('customer_id');

        $users = User::orderBy('name', 'ASC')->pluck('name', 'id');

        // Staff/hafiz: all customers for add + filter. Admin: optional salesperson scope.
        if ($isSalesperson) {
            $customers = Customer::orderBy('nama', 'ASC')->pluck('nama', 'id');
            $filterCustomers = $customers;
        } else {
            $customers = LedgerHelper::customersForFilter($salespersonId);
            $filterCustomers = $customers;

            if (!empty($salespersonId) && !empty($customerId) && !isset($customers[$customerId])) {
                $customerId = null;
                $request->query->remove('customer_id');
            }
        }

        $totalBalance = $this->calculateTotalBalance($request);

        $paymentOptions = PaymentHelper::paymentOptions();

        $salespersonCustomerCount = 0;
        $sharedCustomerCount = 0;
        $selectedSalespersonName = null;

        if (!empty($salespersonId)) {
            $salespersonCustomerCount = count(LedgerHelper::customerIdsForSalesperson($salespersonId));
            $selectedSalespersonName = optional(User::find($salespersonId))->name;
        }

        $lockedSalespersonId = $isSalesperson ? auth()->id() : null;
        $todayDate = now()->toDateString();
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        $dateFiltered = !empty($dateFrom) || !empty($dateTo);
        $canAddLedgerCharge = $this->canAddLedgerCharge();

        // Received-amounts view defaults to today. Customer ledger stays unfiltered until dates are chosen.
        if ($isSalesperson && empty($customerId) && !$dateFiltered) {
            $dateFrom = $todayDate;
            $dateTo = $todayDate;
        }

        if (!empty($dateFrom) && !empty($dateTo) && $dateFrom > $dateTo) {
            $tmp = $dateFrom;
            $dateFrom = $dateTo;
            $dateTo = $tmp;
        }

        $ledgerEntries = collect();
        $selectedCustomer = null;
        if ($isSalesperson) {
            if (!empty($customerId)) {
                $selectedCustomer = Customer::find($customerId);
                $query = Ledger::with(['customer', 'paymentAccount', 'paymentSplits'])
                    ->where('customer_id', $customerId)
                    ->orderBy('transaction_date', 'asc')
                    ->orderBy('id', 'asc');
                $running = 0;
                $allEntries = $query->get()->map(function ($entry) use (&$running) {
                    $running += $entry->bill_amount - $entry->amount_paid;
                    $entry->running_balance = $running;
                    return $entry;
                });
                $totalBalance = $running;

                if ($dateFiltered) {
                    $ledgerEntries = $allEntries->filter(function ($entry) use ($dateFrom, $dateTo) {
                        $d = date('Y-m-d', strtotime($entry->transaction_date));
                        if (!empty($dateFrom) && $d < $dateFrom) {
                            return false;
                        }
                        if (!empty($dateTo) && $d > $dateTo) {
                            return false;
                        }
                        return true;
                    })->values();
                } else {
                    $ledgerEntries = $allEntries;
                }
            } else {
                // Date search: received amounts only (no sale-bill rows)
                $query = Ledger::with(['customer', 'paymentAccount', 'paymentSplits'])
                    ->where('salesman_id', auth()->id())
                    ->where('amount_paid', '>', 0)
                    ->where(function ($q) {
                        $q->whereNull('bill_number')->orWhere('bill_number', '');
                    })
                    ->orderBy('id', 'desc');
                LedgerHelper::applyDateFilter($query, $dateFrom, $dateTo);
                $ledgerEntries = $query->get();
                $totalBalance = 0;
            }
        }

        return view('ledger.index', compact(
            'customers',
            'filterCustomers',
            'totalBalance',
            'users',
            'salespersonCustomerCount',
            'sharedCustomerCount',
            'selectedSalespersonName',
            'paymentOptions',
            'isSalesperson',
            'lockedSalespersonId',
            'todayDate',
            'dateFrom',
            'dateTo',
            'dateFiltered',
            'ledgerEntries',
            'selectedCustomer',
            'canAddLedgerCharge'
        ));
    }

    private function calculateTotalBalance(Request $request)
    {
        $customerId = $request->query('customer_id');
        $salespersonId = $request->query('salesperson_id');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $query = Ledger::query();

        if (!empty($customerId)) {
            $query->where('customer_id', $customerId);
        }

        LedgerHelper::applySalespersonFilter($query, $salespersonId);
        LedgerHelper::applyDateFilter($query, $dateFrom, $dateTo);

        return LedgerHelper::outstandingBalance($query);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $isSalesperson = $this->isSalesperson();
        $today = now()->toDateString();

        // Staff/hafiz: force own salesperson + today's date only
        if ($isSalesperson) {
            $request->merge([
                'salesman_id' => auth()->id(),
                'transaction_date' => $today,
            ]);
        }

        $entryType = $request->input('entry_type', 'payment');
        if (!in_array($entryType, ['payment', 'charge'], true)) {
            $entryType = 'payment';
        }

        if ($entryType === 'charge' && !$this->canAddLedgerCharge()) {
            return response()->json(['message' => 'Only Usman and Shoaib can add ledger entries.'], 403);
        }

        // Map single amount field into bill_amount (charge) or amount_paid (payment)
        $amount = $request->input('ledger_amount', $request->input(
            $entryType === 'charge' ? 'bill_amount' : 'amount_paid'
        ));

        $paymentSplits = [];
        $paymentMethod = null;
        $paymentAccount = null;

        if ($entryType === 'charge') {
            $request->merge([
                'bill_amount' => $amount,
                'amount_paid' => 0,
                'payment_method' => null,
                'payment_account' => null,
            ]);
        } else {
            // Prefer split arrays (same as pending orders); fall back to single method fields
            $hasSplitArrays = $request->has('pay_method') || $request->has('pay_amount');
            if ($hasSplitArrays) {
                $paymentResult = PaymentHelper::validatePaymentSplits(
                    $request->input('pay_method', []),
                    $request->input('pay_account', []),
                    $request->input('pay_amount', [])
                );

                if (!empty($paymentResult['error'])) {
                    return response()->json(['message' => $paymentResult['error']], 422);
                }

                $paymentSplits = $paymentResult['splits'];
                if (empty($paymentSplits)) {
                    return response()->json(['message' => 'Please select how payment was received.'], 422);
                }

                $amount = $paymentResult['total_paid'];
                $paymentMethod = $paymentSplits[0]['payment_method'];
                $paymentAccount = $paymentSplits[0]['payment_account'];
            } else {
                $single = PaymentHelper::validateSinglePayment(
                    $request->input('payment_method'),
                    $request->input('payment_account'),
                    $amount
                );
                if (!empty($single['error'])) {
                    return response()->json(['message' => $single['error']], 422);
                }
                $paymentMethod = $single['payment_method'];
                $paymentAccount = $single['payment_account'];
                if ($paymentMethod) {
                    $paymentSplits = [[
                        'payment_method' => $paymentMethod,
                        'payment_account' => $paymentAccount,
                        'amount' => round((float) $amount, 2),
                    ]];
                }
            }

            $request->merge([
                'bill_amount' => 0,
                'amount_paid' => $amount,
                'payment_method' => $paymentMethod,
                'payment_account' => $paymentAccount,
            ]);
        }

        $rules = [
            'customer_id' => 'required',
            'entry_type' => 'nullable|in:payment,charge',
            'bill_amount' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
            'transaction_date' => 'required|date',
            'payment_method' => 'nullable|string|in:cash,easypaisa,jazzcash,bank_account,discount,return',
            'payment_account' => 'nullable|integer',
            'salesman_id' => 'required|integer|exists:users,id',
        ];

        if ($entryType === 'charge') {
            $rules['bill_amount'] = 'required|numeric|min:0.01';
            $rules['description'] = 'required|string|max:1000';
        } else {
            $rules['amount_paid'] = 'required|numeric|min:0.01';
        }

        if ($isSalesperson) {
            $rules['transaction_date'] = 'required|date|in:' . $today;
        }

        $validatedData = $request->validate($rules, [
            'transaction_date.in' => 'Only today\'s date is allowed for ledger entries.',
            'bill_amount.min' => 'Please enter a charge amount greater than zero.',
            'amount_paid.min' => 'Please enter an amount paid greater than zero.',
            'description.required' => 'Please enter a description (e.g. Builty, Bykea).',
        ]);

        try {
            $ledger = Ledger::create([
                'customer_id' => $validatedData['customer_id'],
                'salesman_id' => $validatedData['salesman_id'],
                'bill_amount' => $validatedData['bill_amount'],
                'amount_paid' => $validatedData['amount_paid'],
                'payment_method' => $paymentMethod,
                'payment_account' => $paymentAccount,
                'description' => $validatedData['description'] ?? null,
                'transaction_date' => $validatedData['transaction_date'],
            ]);

            // Only payments sync into account cash book / Payment Received
            if ($entryType === 'payment') {
                $this->syncPaymentSplits($ledger, $paymentSplits);
                AccountLedgerHelper::syncFromLedger($ledger);
            }

            return response()->json([
                'message' => $entryType === 'charge' ? 'Ledger added' : 'Received amount added',
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error creating ledger'], 500);
        }
    }

    protected function syncPaymentSplits(Ledger $ledger, array $splits)
    {
        $ledger->paymentSplits()->delete();

        foreach ($splits as $split) {
            LedgerPayment::create([
                'ledger_id' => $ledger->id,
                'payment_method' => $split['payment_method'],
                'payment_account' => $split['payment_account'],
                'amount' => $split['amount'],
            ]);
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        if (!$this->isAdmin()) {
            return abort(403, 'Only admin can edit ledger');
        }
    }

    public function update(Request $request, $id)
    {
        if (!$this->isAdmin()) {
            return abort(403, 'Only admin can update ledger');
        }
    }

    public function destroy($id)
    {
        if (!$this->isAdmin()) {
            return abort(403, 'Only admin can delete ledger');
        }

        $ledger = Ledger::with('paymentSplits')->find($id);
        if ($ledger) {
            $touched = [];
            $splits = PaymentHelper::splitsForLedger($ledger);
            foreach ($splits as $split) {
                $paymentId = AccountLedgerHelper::resolvePaymentId(
                    $split->payment_method,
                    $split->payment_account
                );
                if ($paymentId !== false) {
                    $touched[] = $paymentId;
                }
            }

            \App\AccountLedger::where('source', 'ledger')->where('source_id', $ledger->id)->delete();
            Ledger::destroy($id);

            foreach (array_unique($touched, SORT_REGULAR) as $paymentId) {
                AccountLedgerHelper::rebuild($paymentId);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Ledger Deleted',
        ]);
    }
}
