<?php

namespace App\Http\Controllers;

use App\Customer;
use App\Helpers\LedgerHelper;
use App\Helpers\PaymentHelper;
use App\Ledger;
use App\Payment;
use App\User;
use Illuminate\Http\Request;
use PDF;
use Yajra\DataTables\DataTables;

class LedgerController extends Controller
{
    public function exportPDF(Request $request)
    {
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

        $query = Ledger::with(['customer', 'paymentAccount']);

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
                if ($ledger->amount_paid > 0 && $ledger->payment_method) {
                    $paymentLabel = PaymentHelper::formatPaymentLabel(
                        $ledger->payment_method,
                        $ledger->payment_account,
                        $paymentsById
                    );
                    $text .= '<br><small class="text-muted">' . e($paymentLabel) . '</small>';
                }
                return $text;
            })
            ->editColumn('transaction_date', function ($ledger) {
                return date('Y-m-d', strtotime($ledger->transaction_date));
            })
            ->addColumn('action', function ($ledger) {
                $actions = '';
                if (auth()->user()->role === 'admin') {
                    $actions .= '<a onclick="editForm(' . $ledger->id . ')" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-edit"></i> Edit</a> ';
                    $actions .= '<a onclick="deleteData(' . $ledger->id . ')" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i> Delete</a>';
                }
                return $actions;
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
        $salespersonId = $request->query('salesperson_id');
        $customerId = $request->query('customer_id');

        $users = User::orderBy('name', 'ASC')->pluck('name', 'id');
        $customers = LedgerHelper::customersForFilter($salespersonId);

        // If selected customer is not in salesperson's list, drop it
        if (!empty($salespersonId) && !empty($customerId) && !isset($customers[$customerId])) {
            $customerId = null;
            $request->query->remove('customer_id');
        }

        $totalBalance = $this->calculateTotalBalance($request);

        $paymentOptions = PaymentHelper::paymentOptions();

        $salespersonCustomerCount = 0;
        $sharedCustomerCount = 0;
        $selectedSalespersonName = null;

        if (!empty($salespersonId)) {
            $salespersonCustomerCount = count(LedgerHelper::customerIdsForSalesperson($salespersonId));
            $sharedCustomerCount = count(LedgerHelper::sharedCustomerIds($salespersonId));
            $selectedSalespersonName = optional(User::find($salespersonId))->name;
        }

        return view('ledger.index', compact(
            'customers',
            'totalBalance',
            'users',
            'salespersonCustomerCount',
            'sharedCustomerCount',
            'selectedSalespersonName',
            'paymentOptions'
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
        $validatedData = $request->validate([
            'customer_id' => 'required',
            'bill_amount' => 'required|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
            'transaction_date' => 'required|date',
            'payment_method' => 'nullable|string|in:cash,easypaisa,jazzcash,bank_account',
            'payment_account' => 'nullable|integer',
        ]);

        $paymentResult = PaymentHelper::validateSinglePayment(
            $request->input('payment_method'),
            $request->input('payment_account'),
            $validatedData['amount_paid']
        );

        if (!empty($paymentResult['error'])) {
            return response()->json(['message' => $paymentResult['error']], 422);
        }

        try {
            Ledger::create([
                'customer_id' => $validatedData['customer_id'],
                'salesman_id' => $request->salesman_id ?? null,
                'bill_amount' => $validatedData['bill_amount'],
                'amount_paid' => $validatedData['amount_paid'],
                'payment_method' => $paymentResult['payment_method'],
                'payment_account' => $paymentResult['payment_account'],
                'description' => $validatedData['description'] ?? null,
                'transaction_date' => $validatedData['transaction_date'],
            ]);

            return response()->json(['message' => 'Ledger created successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error creating ledger'], 500);
        }
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        Ledger::destroy($id);

        return response()->json([
            'success' => true,
            'message' => 'Ledger Deleted',
        ]);
    }
}
