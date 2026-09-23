<?php

namespace App\Http\Controllers;


use App\Customer;
use App\Exports\ExportCustomers;
use App\Imports\CustomersImport;
use App\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Excel;
use PDF;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin,staff,hafiz');
    }

    private function isAdmin()
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::orderBy('name', 'ASC')->pluck('name', 'id');
        return view('customers.index', compact('users'));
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
    public function store(Request $request)
    {
        $this->validate($request, [
            'nama'      => 'required',
            // 'alamat'    => 'required',
            // 'email'     => 'required|unique:customers',
            'telepon'   => 'required|regex:/^[0-9]{11}$/',
            'salesperson_id' => 'nullable|exists:users,id',
        ], [
            'telepon.regex' => 'Phone must be 11 digits like 03025330704',
        ]);

        $data = $request->all();
        $data['salesperson_id'] = $request->salesperson_id ?: null;
        Customer::create($data);

        return response()->json([
            'success'    => true,
            'message'    => 'Customer Created'
        ]);

    }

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
        if (!$this->isAdmin()) {
            return abort(403, 'Only admin can edit customers');
        }

        $customer = Customer::find($id);
        return $customer;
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
        if (!$this->isAdmin()) {
            return abort(403, 'Only admin can update customers');
        }

        $this->validate($request, [
            'nama'      => 'required|string|min:2',
            // 'alamat'    => 'required|string|min:2',
            // 'email'     => 'required|string|email|max:255|unique:customers',
            'telepon'   => 'required|regex:/^[0-9]{11}$/',
            'salesperson_id' => 'nullable|exists:users,id',
        ], [
            'telepon.regex' => 'Phone must be 11 digits like 03025330704',
        ]);

        $customer = Customer::findOrFail($id);

        $data = $request->all();
        $data['salesperson_id'] = $request->salesperson_id ?: null;
        $customer->update($data);

        return response()->json([
            'success'    => true,
            'message'    => 'Customer Updated'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if (!$this->isAdmin()) {
            return abort(403, 'Only admin can delete customers');
        }

        $customer = Customer::findOrFail($id);

        if ($customer->ledgers()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete customer with ledger records'
            ], 422);
        }

        $customer->delete();

        return response()->json([
            'success'    => true,
            'message'    => 'Customer Delete'
        ]);
    }

    public function apiCustomers()
    {
        $customer = Customer::query()->with('salesperson')->orderBy('id', 'desc');
        $isAdmin = $this->isAdmin();

        return Datatables::of($customer)
            ->addColumn('salesperson_name', function ($customer) {
                return $customer->salesperson ? $customer->salesperson->name : '';
            })
            ->addColumn('action', function($customer) use ($isAdmin) {
                if (!$isAdmin) {
                    return '';
                }

                return '<a onclick="editForm('. $customer->id .')" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-edit"></i> Edit</a> ' .
                    '<a onclick="deleteData('. $customer->id .')" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i> Delete</a>';
            })
            ->rawColumns(['action'])->make(true);
    }

    public function ImportExcel(Request $request)
    {
        if (!$this->isAdmin()) {
            return abort(403, 'Only admin can import customers');
        }

        //Validasi
        $this->validate($request, [
            'file' => 'required|mimes:xls,xlsx'
        ]);

        if ($request->hasFile('file')) {
            //UPLOAD FILE
            $file = $request->file('file'); //GET FILE
            Excel::import(new CustomersImport, $file); //IMPORT FILE
            return redirect()->back()->with(['success' => 'Upload file data customers !']);
        }

        return redirect()->back()->with(['error' => 'Please choose file before!']);
    }


    public function exportCustomersAll()
    {
        if (!$this->isAdmin()) {
            return abort(403, 'Only admin can export customers');
        }

        $customers = Customer::all();
        $pdf = PDF::loadView('customers.CustomersAllPDF',compact('customers'));
        return $pdf->download('customers.pdf');
    }

    public function exportExcel()
    {
        if (!$this->isAdmin()) {
            return abort(403, 'Only admin can export customers');
        }

        return (new ExportCustomers)->download('customers.xlsx');
    }
}
