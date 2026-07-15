<?php

namespace App\Http\Controllers;

use App\Exports\ExportSuppliers;
use App\Imports\SuppliersImport;
use App\Ledger;
use App\Customer;
use Excel;
use Illuminate\Http\Request;
use PDF;
use Yajra\DataTables\DataTables;


class LedgerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    //  public function exportPDF(Request $request)
    // {
    //     $customerId = $request->query('customer_id');
    //     $dateFrom = $request->query('date_from');
    //     $dateTo = $request->query('date_to');
        
    //     if (!$customerId) {
    //         return redirect()->back()->with('error', 'Please select a customer first.');
    //     }
        
    //     // Get customer details
    //     $customer = Customer::findOrFail($customerId);
        
    //     // Build query with optional date filtering
    //     $query = Ledger::where('customer_id', $customerId);
        
    //     if ($dateFrom) {
    //         $query->where('transaction_date', '>=', $dateFrom);
    //     }
        
    //     if ($dateTo) {
    //         $query->where('transaction_date', '<=', $dateTo);
    //     }
        
    //     $ledgerEntries = $query->orderBy('transaction_date', 'desc')->get();
        
    //     // Calculate totals
    //     $totalBillAmount = $ledgerEntries->sum('bill_amount');
    //     $totalPaidAmount = $ledgerEntries->sum('amount_paid');
    //     $totalDueAmount = $totalBillAmount - $totalPaidAmount;
        
    //     // Additional statistics
    //     $paidEntries = $ledgerEntries->where('bill_amount', '<=', 'amount_paid')->count();
    //     $unpaidEntries = $ledgerEntries->where('amount_paid', 0)->count();
    //     $partialEntries = $ledgerEntries->where('amount_paid', '>', 0)
    //                                   ->where('amount_paid', '<', 'bill_amount')->count();
        
    //     $data = [
    //         'customer' => $customer,
    //         'ledgerEntries' => $ledgerEntries,
    //         'totalBillAmount' => $totalBillAmount,
    //         'totalPaidAmount' => $totalPaidAmount,
    //         'totalDueAmount' => $totalDueAmount,
    //         'paidEntries' => $paidEntries,
    //         'unpaidEntries' => $unpaidEntries,
    //         'partialEntries' => $partialEntries,
    //         'dateFrom' => $dateFrom,
    //         'dateTo' => $dateTo,
    //         'generatedDate' => now()->format('Y-m-d H:i:s'),
    //         'totalEntries' => $ledgerEntries->count()
    //     ];
        
    //     $pdf = PDF::loadView('ledger.pdf_export', $data);
    //     $pdf->setPaper('A4', 'portrait');
        
    //     $filename = 'ledger_' . str_replace(' ', '_', $customer->nama) . '_' . now()->format('Ymd_His') . '.pdf';
        
    //     return $pdf->download($filename);
    // }

    // public function apiLedger(Request $request)
    // {
    //     $customerId = $request->query('customer_id');
        
    //     // Build the query with optional filtering
    //     $query = Ledger::with('customer');
        
    //     if (!empty($customerId)) {
    //         $query->where('customer_id', $customerId);
    //     }
        
    //     return Datatables::of($query)
    //         ->addColumn('customer_name', function ($ledger) {
    //             return $ledger->customer ? $ledger->customer->nama : '-';
    //         })
    //         ->editColumn('bill_amount', function ($ledger) {
    //             return number_format($ledger->bill_amount, 2);
    //         })
    //         ->editColumn('amount_paid', function ($ledger) {
    //             return number_format($ledger->amount_paid, 2);
    //         })
    //         ->addColumn('due_amount', function ($ledger) {
    //             $due = $ledger->bill_amount - $ledger->amount_paid;
    //             return '<span style="color: ' . ($due > 0 ? '#dc3545' : '#28a745') . '">' . 
    //                   number_format($due, 2) . '</span>';
    //         })
    //         ->editColumn('transaction_date', function ($ledger) {
    //             return date('Y-m-d', strtotime($ledger->transaction_date));
    //         })
    //         ->addColumn('status', function ($ledger) {
    //             $status = $ledger->bill_amount == $ledger->amount_paid ? 'Paid' : 
    //                      ($ledger->amount_paid > 0 ? 'Partial' : 'Unpaid');
    //             $color = $status == 'Paid' ? '#28a745' : ($status == 'Partial' ? '#ffc107' : '#dc3545');
    //             return '<span style="color: ' . $color . '">' . $status . '</span>';
    //         })
    //         ->addColumn('action', function ($ledger) {
    //             $actions = '';
    //             if (auth()->user()->role === 'admin') {
    //                 $actions .= '<a onclick="editForm(' . $ledger->id . ')" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-edit"></i> Edit</a> ';
    //                 $actions .= '<a onclick="deleteData(' . $ledger->id . ')" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i> Delete</a>';
    //             }
    //             return $actions;
    //         })
    //         ->rawColumns(['action', 'due_amount', 'status'])
    //         ->make(true);
    // }
    
    public function exportPDF(Request $request)
    {
        $customerId = $request->query('customer_id');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        
        if (!$customerId) {
            return redirect()->back()->with('error', 'Please select a customer first.');
        }
        
        // Get customer details
        $customer = Customer::findOrFail($customerId);
        
        // Build query with optional date filtering
        $query = Ledger::where('customer_id', $customerId);
        
        // Add date filtering - same logic as apiLedger method
        if (!empty($dateFrom) && !empty($dateTo)) {
            // If both dates are the same, search for specific date
            if ($dateFrom == $dateTo) {
                $query->whereDate('transaction_date', $dateFrom);
            } else {
                // Range search
                $query->whereDate('transaction_date', '>=', $dateFrom)
                      ->whereDate('transaction_date', '<=', $dateTo);
            }
        } elseif (!empty($dateFrom)) {
            $query->whereDate('transaction_date', '>=', $dateFrom);
        } elseif (!empty($dateTo)) {
            $query->whereDate('transaction_date', '<=', $dateTo);
        }
        
        $ledgerEntries = $query->orderBy('transaction_date', 'desc')->get();
        
        // Calculate totals
        $totalBillAmount = $ledgerEntries->sum('bill_amount');
        $totalPaidAmount = $ledgerEntries->sum('amount_paid');
        $totalDueAmount = $totalBillAmount - $totalPaidAmount;
        
        // Additional statistics
        $paidEntries = $ledgerEntries->where('bill_amount', '<=', 'amount_paid')->count();
        $unpaidEntries = $ledgerEntries->where('amount_paid', 0)->count();
        $partialEntries = $ledgerEntries->where('amount_paid', '>', 0)
                                      ->where('amount_paid', '<', 'bill_amount')->count();
        
        $data = [
            'customer' => $customer,
            'ledgerEntries' => $ledgerEntries,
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
        
        return $pdf->download($filename);
    }
    public function apiLedger(Request $request)
    {
        $customerId = $request->query('customer_id');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        
        // Build the query with optional filtering
        $query = Ledger::with('customer');
        
        if (!empty($customerId)) {
            $query->where('customer_id', $customerId);
        }
        
        // Add date filtering
        if (!empty($dateFrom) && !empty($dateTo)) {
            // If both dates are the same, search for specific date
            if ($dateFrom == $dateTo) {
                $query->whereDate('transaction_date', $dateFrom);
            } else {
                // Range search
                $query->whereDate('transaction_date', '>=', $dateFrom)
                      ->whereDate('transaction_date', '<=', $dateTo);
            }
        } elseif (!empty($dateFrom)) {
            $query->whereDate('transaction_date', '>=', $dateFrom);
        } elseif (!empty($dateTo)) {
            $query->whereDate('transaction_date', '<=', $dateTo);
        }
        
        return Datatables::of($query)
            ->addColumn('customer_name', function ($ledger) {
                return $ledger->customer ? $ledger->customer->nama : '-';
            })
            ->editColumn('bill_amount', function ($ledger) {
                return number_format($ledger->bill_amount, 2);
            })
            ->editColumn('amount_paid', function ($ledger) {
                return number_format($ledger->amount_paid, 2);
            })
            ->addColumn('due_amount', function ($ledger) {
                $due = $ledger->bill_amount - $ledger->amount_paid;
                return '<span style="color: ' . ($due > 0 ? '#dc3545' : '#28a745') . '">' . 
                       number_format($due, 2) . '</span>';
            })
            ->editColumn('transaction_date', function ($ledger) {
                return date('Y-m-d', strtotime($ledger->transaction_date));
            })
            ->addColumn('status', function ($ledger) {
                $status = $ledger->bill_amount == $ledger->amount_paid ? 'Paid' : 
                         ($ledger->amount_paid > 0 ? 'Partial' : 'Unpaid');
                $color = $status == 'Paid' ? '#28a745' : ($status == 'Partial' ? '#ffc107' : '#dc3545');
                return '<span style="color: ' . $color . '">' . $status . '</span>';
            })
            ->addColumn('action', function ($ledger) {
                $actions = '';
                if (auth()->user()->role === 'admin') {
                    $actions .= '<a onclick="editForm(' . $ledger->id . ')" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-edit"></i> Edit</a> ';
                    $actions .= '<a onclick="deleteData(' . $ledger->id . ')" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i> Delete</a>';
                }
                return $actions;
            })
            ->rawColumns(['action', 'due_amount', 'status'])
            ->make(true);
    }

    // Method to get customer summary for dashboard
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
    public function index()
    {
        $ledger = Ledger::all();

        $customers = Customer::orderBy('nama','ASC')
            ->get()
            ->pluck('nama','id');

        return view('ledger.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // In your LedgerController
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'customer_id' => 'required',
            'amount_paid' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
        ]);

        try {
            $ledger = Ledger::create($validatedData);
            return response()->json(['message' => 'Ledger created successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error creating ledger'], 500);
        }
    }

    // public function apiLedger(Request $request)
    // {
    //     // Get the customer_id from query parameters
    //     $customerId = $request->query('customer_id');

    //     // Build the query with optional filtering
    //     $query = Ledger::with('customer');

    //     if (!empty($customerId)) {
    //         $query->where('customer_id', $customerId);
    //     }

    //     $ledger = $query->get();

    //     // Calculate total due for footer
    //     $totalDue = $ledger->sum(function ($item) {
    //         return $item->bill_amount - $item->amount_paid;
    //     });

    //     return Datatables::of($ledger)
    //         ->addColumn('customer_name', function ($ledger) {
    //             return $ledger->customer ? $ledger->customer->nama : '-';
    //         })
    //         ->addColumn('action', function ($ledger) {
    //             return 
    //                 // '<a onclick="editForm(' . $ledger->id . ')" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-edit"></i> Edit</a> ' .
    //                 '<a onclick="deleteData(' . $ledger->id . ')" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i> Delete</a>';
    //         })
    //         ->rawColumns(['action'])
    //         ->with('totalDue', number_format($totalDue, 2))
    //         ->make(true);
    // }



    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Ledger::destroy($id);

		return response()->json([
			'success' => true,
			'message' => 'Ledger Deleted',
		]);
    }
}
