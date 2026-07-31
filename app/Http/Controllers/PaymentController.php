<?php

namespace App\Http\Controllers;

use App\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function abortUnlessAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(401, 'Unauthorized');
        }
    }

    public function index()
    {
        $this->abortUnlessAdmin();

        return view('payments.index');
    }

    public function store(Request $request)
    {
        $this->abortUnlessAdmin();

        $this->validate($request, [
            'method' => 'required|in:easypaisa,jazzcash,bank_account',
            'name' => 'required|string|max:120',
            'account_no' => 'nullable|string|max:80',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'nullable|boolean',
        ]);

        Payment::create([
            'method' => $request->method,
            'name' => $request->name,
            'account_no' => $request->account_no,
            'sort_order' => $request->filled('sort_order') ? (int) $request->sort_order : 0,
            'is_active' => $request->has('is_active') ? (int) (bool) $request->is_active : 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment option added.',
        ]);
    }

    public function edit($id)
    {
        $this->abortUnlessAdmin();

        return Payment::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $this->abortUnlessAdmin();

        $this->validate($request, [
            'method' => 'required|in:easypaisa,jazzcash,bank_account',
            'name' => 'required|string|max:120',
            'account_no' => 'nullable|string|max:80',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'nullable|boolean',
        ]);

        $payment = Payment::findOrFail($id);
        $payment->update([
            'method' => $request->method,
            'name' => $request->name,
            'account_no' => $request->account_no,
            'sort_order' => $request->filled('sort_order') ? (int) $request->sort_order : 0,
            'is_active' => $request->has('is_active') ? (int) (bool) $request->is_active : 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Payment option updated.',
        ]);
    }

    public function destroy($id)
    {
        $this->abortUnlessAdmin();

        Payment::destroy($id);

        return response()->json([
            'success' => true,
            'message' => 'Payment option deleted.',
        ]);
    }

    public function apiPayments()
    {
        $this->abortUnlessAdmin();

        $methodLabels = [
            'easypaisa' => 'EasyPaisa',
            'jazzcash' => 'JazzCash',
            'bank_account' => 'Bank Account',
        ];

        $payments = Payment::orderBy('method')->orderBy('sort_order')->orderBy('id');

        return DataTables::of($payments)
            ->addColumn('method_label', function ($row) use ($methodLabels) {
                return isset($methodLabels[$row->method]) ? $methodLabels[$row->method] : $row->method;
            })
            ->addColumn('status_label', function ($row) {
                if ($row->is_active) {
                    return '<span class="label label-success">Active</span>';
                }
                return '<span class="label label-default">Inactive</span>';
            })
            ->addColumn('action', function ($row) {
                return '<a onclick="editForm(' . $row->id . ')" class="btn btn-primary btn-xs"><i class="fa fa-edit"></i> Edit</a> '
                    . '<a onclick="deleteData(' . $row->id . ')" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> Delete</a>';
            })
            ->rawColumns(['status_label', 'action'])
            ->make(true);
    }
}
