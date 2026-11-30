<?php

namespace App\Http\Controllers;

use App\Category;
use App\Customer;
use App\Helpers\BillNumberHelper;
use App\Helpers\LedgerHelper;
use App\Helpers\PaymentHelper;
use App\Ledger;
use App\Payment;
use App\PendingOrder;
use App\User;
use App\Exports\ExportProdukKeluar;
use App\Product;
use App\Product_Keluar;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use PDF;


class ProductKeluarController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin,staff');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    
    //COST PRICE 
    public function getProductCostPrice($productId)
    {
        $product = Product::findOrFail($productId);
        return response()->json([
            'cost_price' => $product->cost_price ?? 0
        ]);
    }

    public function index()
    {

        $categories  = Category::ordered()
        ->get()
        ->pluck('name', 'id');
        $products = Product::orderBy('nama','ASC')
            ->get()
            ->pluck('nama','id');

        $customers = Customer::orderBy('nama','ASC')
            ->get()
            ->pluck('nama','id');
            
        $users = User::orderBy('name','ASC')
            ->get()
            ->pluck('name','id');

        $invoice_data = Product_Keluar::all();
        return view('product_keluar.index', compact('categories', 'products','customers','users', 'invoice_data'));
    }
    
    // public function TrackProductSale(Request $request)
    // {
    //     // Customer dropdown
    //     $users = User::orderBy('name', 'ASC')
    //         ->pluck('name', 'id');
            
    //     // Get filter values from query string
    //     $salesperson = $request->query('salesperson'); // or $request->input('salesperson')
    //     $fromDate    = $request->query('from_date');
    //     $toDate      = $request->query('to_date');
    
    
        
       
    //     return view('product_keluar.track_product_sale', compact(
    //         'users'
    //     ));
    // }
    
    
    // working before by defualt show all
    // public function TrackProductSale(Request $request)
    // {
    //     // Customer dropdown
    //     $users = User::orderBy('name', 'ASC')
    //         ->pluck('name', 'id');
            
    //     // Get filter values from query string
    //     $salesperson = $request->query('salesperson');
    //     $fromDate    = $request->query('from_date');
    //     $toDate      = $request->query('to_date');
    
    //     // Initialize empty collection for product sales
    //     $productSales = collect();
        
    //     // Get product sales data if filters are provided
    //     if ($salesperson && $fromDate && $toDate) {
    //         $productSales = Product_Keluar::join('products', 'product_keluar.product_id', '=', 'products.id')
    //             ->where('product_keluar.user_id', $salesperson)
    //             ->whereDate('product_keluar.tanggal', '>=', $fromDate)
    //             ->whereDate('product_keluar.tanggal', '<=', $toDate)
    //             ->selectRaw('products.nama, SUM(product_keluar.qty) as total_sold')
    //             ->groupBy('products.id', 'products.nama')
    //             ->orderBy('products.nama')
    //             ->get();
    //     }
        
    //     return view('product_keluar.track_product_sale', compact(
    //         'users',
    //         'productSales',
    //         'salesperson',
    //         'fromDate', 
    //         'toDate'
    //     ));
    // }
    
    
    // showing by default all products sales count
    public function TrackProductSale(Request $request)
    {
        // Customer dropdown
        $users = User::orderBy('name', 'ASC')
            ->pluck('name', 'id');
            
        // Get filter values from query string
        $salesperson = $request->query('salesperson');
        $fromDate    = $request->query('from_date');
        $toDate      = $request->query('to_date');
    
        // Build base query
        $query = Product_Keluar::join('products', 'product_keluar.product_id', '=', 'products.id')
            ->selectRaw('products.nama, SUM(product_keluar.qty) as total_sold')
            ->groupBy('products.id', 'products.nama')
            ->orderByDesc('total_sold'); // 🔹 Sort by most sold first
    
        // Apply filters only if provided
        if ($salesperson) {
            $query->where('product_keluar.user_id', $salesperson);
        }
        if ($fromDate) {
            $query->whereDate('product_keluar.tanggal', '>=', $fromDate);
        }
        if ($toDate) {
            $query->whereDate('product_keluar.tanggal', '<=', $toDate);
        }
    
        // Execute query
        $productSales = $query->get();
    
        return view('product_keluar.track_product_sale', compact(
            'users',
            'productSales',
            'salesperson',
            'fromDate', 
            'toDate'
        ));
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
        $this->normalizeCostPrices($request);

        $this->validate($request, [
            'bill_number' => 'required|unique:product_keluar',
            'product_id' => 'required|array',
            'product_id.*' => 'required|exists:products,id',
            'qty' => 'required|array',
            'qty.*' => 'required|integer|min:1',
            'customer_id' => 'required|exists:customers,id',
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'cost_price' => 'required|array',
            'cost_price.*' => 'required|numeric',
            'price' => 'required|array',
            'price.*' => 'required|numeric',
            'total' => 'required|array',
            'total.*' => 'required|numeric',
            'total_paid' => 'required|numeric',
            'category_id' => 'required|array',
            'category_id.*' => 'required',
        ]);
    
        $billNumber = $request->bill_number;
        $customerId = $request->customer_id;
        $user_id = $request->user_id;
        $tanggal = $request->tanggal;
    
        $productIds = $request->product_id;
        $qtys = $request->qty;
        $cost_price = $request->cost_price;
        $prices = $request->price;
        $totals = $request->total;
        $categories = $request->category_id;
        $total_paid = $request->total_paid;
    
        $grandTotal = 0;
    
        // Check stock availability before processing
        $stockErrors = [];
        foreach ($productIds as $index => $productId) {
            $product = Product::findOrFail($productId);
            $requestedQty = $qtys[$index];
    
            if ($product->qty < $requestedQty) {
                if ($product->qty == 0) {
                    $stockErrors[] = "Stock of product '{$product->nama}' is 0, cannot deduct from it.<br>";
                } else {
                    $stockErrors[] = "Insufficient stock for product '{$product->nama}'. Available: {$product->qty}, Requested: {$requestedQty}.<br>";
                }
            }
        }
    
        if (!empty($stockErrors)) {
            return response()->json([
                'success' => false,
                'message' => 'Stock validation failed',
                'errors' => $stockErrors
            ], 400);
        }
    
        foreach ($productIds as $index => $productId) {
            Product_Keluar::create([
                'bill_number' => $billNumber,
                'product_id' => $productId,
                'customer_id' => $customerId,
                'user_id' => $user_id,
                'qty' => $qtys[$index],
                'cost_price' => $cost_price[$index],
                'price' => $prices[$index],
                'total' => $totals[$index],
                'category_id' => $categories[$index],
                'tanggal' => $tanggal,
            ]);
    
            $product = Product::findOrFail($productId);
            $product->qty -= $qtys[$index];
            $product->save();
    
            $grandTotal += $totals[$index];
        }
        
        // $date = now();
        Ledger::create([
            'customer_id' => $customerId,
            'bill_number' => $billNumber,
            'bill_amount' => $grandTotal,
            'amount_paid' => $total_paid,
            'transaction_date' => $tanggal
        ]);
    
        return response()->json([
            'success' => true,
            'message' => 'Products Out Created',
        ]);
    }
    

    
    public function update(Request $request, $billNumber)
    {
         $this->validate($request, [
            'date' => 'required|date',
            'customer_name' => 'required',
            'user_name' => 'required',
            'items' => 'required|array',
            'items.*.category_id' => 'required',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric',
            'items.*.total' => 'required|numeric',
        ]);
        
        // First retrieve all existing items related to this bill
        $existingItems = Product_Keluar::where('bill_number', $billNumber)->get();
        
        // For each existing item, add the quantity back to the product
        foreach ($existingItems as $item) {
            $product = Product::findOrFail($item->product_id);
            $product->qty += $item->qty; // Add back the quantity
            $product->save();
        }
        
        // if value not send for amount_paid
        $oldLedger = Ledger::where('bill_number', $billNumber)->first();
        $amount_paid = $oldLedger ? $oldLedger->total_paid : 0;
        
        // Delete all existing bill items
        Product_Keluar::where('bill_number', $billNumber)->delete();
        
        // Delete old ledger entry for this bill
        Ledger::where('bill_number', $billNumber)->delete();
    
        // Get customer ID from name
        $customer = Customer::where('nama', $request->customer_name)->firstOrFail();
        
        // Get customer ID from name
        $user = User::where('name', $request->user_name)->firstOrFail();
        
        // Track grand total for ledger
        $grandTotal = 0;
    
        // Create new records for each item in the request
        foreach ($request->items as $item) {
            Product_Keluar::create([
                'bill_number' => $billNumber,
                'product_id' => $item['product_id'],
                'customer_id' => $customer->id,
                'user_id' => $user->id,
                'qty' => $item['qty'],
                'price' => $item['price'],
                'total' => $item['total'],
                'category_id' => $item['category_id'],
                'tanggal' => $request->date,
            ]);
            
            // Update product quantity
            $product = Product::findOrFail($item['product_id']);
            $product->qty -= $item['qty'];
            $product->save();
            
            // Add to grand total
            $grandTotal += $item['total'];
        }
        
        // Save new ledger entry
        Ledger::create([
            'customer_id' => $customer->id,
            'bill_number' => $billNumber,
            'bill_amount' => $grandTotal,
            'amount_paid' => $request->total_paid ?? $amount_paid, // you can adjust this based on your form
            'transaction_date' => $request->date,
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Bill and ledger updated successfully',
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

    public function getByCustomer($id)
    {
        $totalDue = Ledger::where('customer_id', $id)
                    ->selectRaw('SUM(bill_amount) - SUM(amount_paid) as total_due')
                    ->value('total_due');
    
        return response()->json([
            'customer_id' => $id,
            'total_due' => round((float) ($totalDue ?? 0), 2),
        ]);
    }    


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $product_keluar = Product_Keluar::find($id);
        return $product_keluar;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $billNumber=$id;
        // Fetch all product_keluar records with the given bill number
        $productKeluars = Product_Keluar::where('bill_number', $billNumber)->get();
    
        if ($productKeluars->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No records found for the given bill number.',
            ], 404);
        }
    
        // Loop through each record and restore product quantity
        foreach ($productKeluars as $record) {
            $product = Product::find($record->product_id);
            if ($product) {
                $product->qty += $record->qty; // Add the quantity back
                $product->save();
            }
    
            // Delete the Product_Keluar record
            $record->delete();
        }
    
        return response()->json([
            'success' => true,
            'message' => 'Records deleted and stock restored successfully.',
        ]);
    }

    // public function apiProductsOut(){
    //     // $product = Product_Keluar::all();

    //     // return Datatables::of($product)
    //     //     ->addColumn('products_name', function ($product){
    //     //         return $product->product->nama;
    //     //     })
    //     //     ->addColumn('customer_name', function ($product){
    //     //         return $product->customer->nama;
    //     //     })
    //     //     ->addColumn('action', function($product){
    //     //         return'<a onclick="editForm('. $product->id .')" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-edit"></i> Edit</a> ' .
    //     //             '<a onclick="deleteData('. $product->id .')" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i> Delete</a>';
    //     //     })
    //     //     ->rawColumns(['products_name','customer_name','action'])->make(true);
            
            
    //     // unique bill number and view bill option
        
    //     // for simple total
        
    //     // $product = Product_Keluar::all()->groupBy('bill_number')
    //     // ->map(function ($group) {
    //     //     // Return first item from each group
    //     //     return $group->first();
    //     // })->values();
    
    //     // for grand total
    //     $product = Product_Keluar::all()
    //             ->groupBy('bill_number')
    //             ->map(function ($group) {
    //                 $first = $group->first();
    //                 $first->total = $group->sum('total'); // Add grand total here
    //                 return $first;
    //             })
    //             ->sortByDesc('id')
    //             ->values();
    
    //     return Datatables::of($product)
    //         ->addColumn('products_name', function ($product){
    //             return $product->product->nama;
    //         })
    //         ->addColumn('customer_name', function ($product){
    //             return $product->customer->nama;
    //         })
    //         ->addColumn('action', function($product){
    //             return'<a onclick="viewBill('. $product->bill_number .')" class="btn btn-primary btn-xs"><i class="fa fa-eye"></i> View Bill</a> ' .
    //                 '<a onclick="editForm('. $product->id .')" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-edit"></i> Edit</a> ' .
    //                 '<a onclick="deleteData('. $product->id .')" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i> Delete</a>';
    //         })
    //         ->rawColumns(['products_name','customer_name','action'])->make(true);

    // }
    
    public function SalespersonSalesTrack(){
      

        $categories  = Category::ordered()
        ->get()
        ->pluck('name', 'id');
        $products = Product::orderBy('nama','ASC')
            ->get()
            ->pluck('nama','id');

        $customers = Customer::orderBy('nama','ASC')
            ->get()
            ->pluck('nama','id');
            
        $users = User::orderBy('name','ASC')
            ->get()
            ->pluck('name','id');

        $invoice_data = Product_Keluar::all();
        $canViewProfit = auth()->check() && auth()->user()->email === 'usman.shani@nhsons.com';
        
        return view('product_keluar.salesperson_sales_track', compact('categories', 'products','customers','users', 'invoice_data', 'canViewProfit'));
    
    }
   
    // public function apiTrackSales(Request $request)     {         $query = Product_Keluar::query();                  // Handle salesperson filtering        
    // if ($request->has('salesperson') && !empty($request->salesperson)) {             $query->where('user_id', $request->salesperson);         }                  // Handle date filtering 
    // if ($request->has('date') && !empty($request->date)) {             // Predefined date ranges from dropdown          
    // $dates = explode('/', $request->date);            
    // $fromDate = $dates[0]; // Start date           
    // $toDate = $dates[1];   // End date                    
    // $query->whereBetween('tanggal', [$fromDate, $toDate]);         }     
    // elseif ($request->has('from_date') && $request->has('to_date') &&  
    // !empty($request->from_date) && !empty($request->to_date)) {             // Custom date range from date inputs             
    // $query->whereBetween('tanggal', [$request->from_date, $request->to_date]);         }                  // Get filtered results and group by bill number     
    // $products = $query->get()             ->groupBy('bill_number')             ->map(function ($group) {                 $first = $group->first();                 $first->total = $group->sum('total'); // Add grand total here                 
    // return $first;             })             ->sortByDesc('id')             ->values();                      return DataTables::of($products)             ->addColumn('products_name', function ($product) {                 return $product->product->nama;             })             ->addColumn('customer_name', function ($product) {                 return $product->customer->nama;             })             ->addColumn('user_name', function ($product) {                 return $product->user->name;             })             ->addColumn('action', function($product) {                 $viewBtn = '<a onclick="viewBill('. $product->bill_number .')" class="btn btn-primary btn-xs"><i class="fa fa-eye"></i> View Bill</a>';                 return $viewBtn;             })             ->rawColumns(['products_name', 'customer_name', 'action'])             ->make(true);     } 

    // public function apiTrackSales(Request $request)
    // {
    //     $query = Product_Keluar::with(['product', 'customer', 'user']);
    
    //     // Handle salesperson filtering
    //     if ($request->has('salesperson') && !empty($request->salesperson)) {
    //         $query->where('user_id', $request->salesperson);
    //     }
    
    //     // Determine date range
    //     $fromDate = null;
    //     $toDate = null;
    
    //     // Handle date filtering
    //     if ($request->has('date') && !empty($request->date)) {
    //         // Predefined date range (e.g., "2025-10-01/2025-10-05")
    //         $dates = explode('/', $request->date);
    //         $fromDate = $dates[0];
    //         $toDate   = $dates[1];
    //         $query->whereBetween('tanggal', [$fromDate, $toDate]);
    //     } 
    //     elseif ($request->has('from_date') && $request->has('to_date') && 
    //             !empty($request->from_date) && !empty($request->to_date)) {
    //         // Custom date range
    //         $fromDate = $request->from_date;
    //         $toDate = $request->to_date;
    //         $query->whereBetween('tanggal', [$fromDate, $toDate]);
    //     } 
    //     else {
    //         // ✅ Default to current month if no date filters are provided
    //         $fromDate = date('Y-m-01');
    //         $toDate  = date('Y-m-t');
    //         $query->whereBetween('tanggal', [$fromDate, $toDate]);
    //     }
    
    //     // Get all products and group by user (salesperson) then by bill_number
    //     $salesData = $query->get()
    //         ->groupBy('user_id')
    //         ->map(function ($userGroup) {
    //             $user = $userGroup->first()->user;
                
    //             $bills = $userGroup->groupBy('bill_number')->map(function ($billGroup) {
    //                 $billInfo = [
    //                     'bill_number'  => $billGroup->first()->bill_number,
    //                     'customer_name'=> $billGroup->first()->customer->nama,
    //                     'date'         => $billGroup->first()->tanggal,
    //                     'items'        => [],
    //                     'bill_total'   => 0,
    //                     'bill_profit'  => 0
    //                 ];
    
    //                 foreach ($billGroup as $item) {
                        
    //                     $product = $item->product ?? Product::find($item->product_id);
                        
    //                     // Get cost price (default 0 if product or cost_price missing)
    //                     $costPrice = $product->cost_price ?? 0;
                        
    //                     $profit = ($item->price - $costPrice) * $item->qty;
    
    //                     $billInfo['items'][] = [
    //                         'product_name' => $item->product->nama,
    //                         'qty'          => $item->qty,
    //                         'price'        => $item->price,
    //                         'total'        => $item->total,
    //                         'cost_price'   => $costPrice,
    //                         'profit'       => $profit
    //                     ];
    
    //                     $billInfo['bill_total'] += $item->total;
    //                     $billInfo['bill_profit'] += $profit;
    //                 }
    
    //                 return $billInfo;
    //             })->values();
                
    //             return [
    //                 'user_id'      => $user->id,
    //                 'user_name'    => $user->name,
    //                 'bills'        => $bills,
    //                 'total_sales'  => $bills->sum('bill_total'),
    //                 'total_profit' => $bills->sum('bill_profit')
    //             ];
    //         })
    //         ->values();
    
    //     // Get bill numbers from the current time period
    //     $billNumbers = $query->pluck('bill_number')->unique()->toArray();
    
    //     // Calculate due amounts
    //     $dueAmounts = collect([]);
    //     $receiveAmounts = collect([]);
        
    //     if (!empty($billNumbers)) {
    //         try {
    //             $ledgers = Ledger::with('customer')
    //                 ->whereIn('bill_number', $billNumbers)
    //                 ->get();
        
    //             if ($ledgers->isNotEmpty()) {
        
    //                 // ====== DUE AMOUNTS ======
    //                 $dueAmounts = $ledgers->groupBy('customer_id')
    //                     ->map(function ($customerLedgers) {
    //                         $customer = $customerLedgers->first()->customer;
    //                         if (!$customer) return null;
        
    //                         $bills = $customerLedgers->groupBy('bill_number')->map(function ($billLedgers) {
    //                             $billNumber = $billLedgers->first()->bill_number;
    //                             $billAmount = $billLedgers->first()->bill_amount ?? 0;
    //                             $totalPaid  = $billLedgers->sum('amount_paid');
    //                             $dueAmount  = $billAmount - $totalPaid;
        
    //                             return [
    //                                 'bill_number' => $billNumber,
    //                                 'bill_amount' => $billAmount,
    //                                 'amount_paid' => $totalPaid,
    //                                 'due_amount'  => $dueAmount
    //                             ];
    //                         })->filter(function ($bill) {
    //                             return $bill['due_amount'] > 0; // due only
    //                         })->values();
        
    //                         if ($bills->isEmpty()) return null;
        
    //                         $totalDue = $bills->sum('due_amount');
        
    //                         return [
    //                             'customer_id'   => $customer->id,
    //                             'customer_name' => $customer->nama,
    //                             'bills'         => $bills,
    //                             'total_due'     => $totalDue
    //                         ];
    //                     })
    //                     ->filter(function ($customer) {
    //                         return $customer !== null && $customer['total_due'] > 0;
    //                     })
    //                     ->values();
        
    //                 // ====== RECEIVE AMOUNTS ======
    //                 // ====== RECEIVE AMOUNTS ======
    //                 $receiveAmounts = $ledgers->groupBy('customer_id')
    //                     ->map(function ($customerLedgers) {
    //                         $customer = $customerLedgers->first()->customer;
    //                         if (!$customer) return null;
                    
    //                         $bills = $customerLedgers->groupBy('bill_number')->map(function ($billLedgers) {
    //                             $billNumber = $billLedgers->first()->bill_number;
    //                             $billAmount = $billLedgers->first()->bill_amount ?? 0;
    //                             $totalPaid  = $billLedgers->sum('amount_paid');
    //                             $receiveAmt = $totalPaid - $billAmount;
                    
    //                             return [
    //                                 'bill_number'     => $billNumber,
    //                                 'bill_amount'     => $billAmount,
    //                                 'amount_paid'     => $totalPaid,
    //                                 'receive_balance' => $receiveAmt
    //                             ];
    //                         })->filter(function ($bill) {
    //                             return $bill['receive_balance'] > 0;
    //                         })->values();
                    
    //                         if ($bills->isEmpty()) return null;
                    
    //                         $totalReceive = $bills->sum('receive_balance');
                    
    //                         return [
    //                             'customer_id'   => $customer->id,
    //                             'customer_name' => $customer->nama,
    //                             'bills'         => $bills,
    //                             'total_receive' => $totalReceive
    //                         ];
    //                     })
    //                     ->filter(function ($customer) {
    //                         return $customer !== null && $customer['total_receive'] > 0;
    //                     })
    //                     ->values();
    //             }
    //         } catch (\Exception $e) {
    //             \Log::error('Error fetching due/receive amounts: ' . $e->getMessage());
    //         }
    //     }

    
    //     return response()->json([
    //         'data' => $salesData,
    //         'due_amounts' => $dueAmounts,
    //         'receive_amounts' => $receiveAmounts
    //     ]);
    // }
    
    public function apiTrackSales(Request $request)
    {
        $query = Product_Keluar::with(['product', 'customer', 'user']);
        $canViewProfit = auth()->check() && auth()->user()->email === 'usman.shani@nhsons.com';
    
        // Handle salesperson filtering
        if ($request->has('salesperson') && !empty($request->salesperson)) {
            $query->where('user_id', $request->salesperson);
        }
    
        // Determine date range
        $fromDate = null;
        $toDate = null;
    
        // Handle date filtering
        if ($request->has('date') && !empty($request->date)) {
            // Predefined date range (e.g., "2025-10-01/2025-10-05")
            $dates = explode('/', $request->date);
            $fromDate = $dates[0];
            $toDate   = $dates[1];
            $query->whereBetween('tanggal', [$fromDate, $toDate]);
        } 
        elseif ($request->has('from_date') && $request->has('to_date') && 
                !empty($request->from_date) && !empty($request->to_date)) {
            // Custom date range
            $fromDate = $request->from_date;
            $toDate = $request->to_date;
            $query->whereBetween('tanggal', [$fromDate, $toDate]);
        } 
        else {
            // ✅ Default to current month if no date filters are provided
            $fromDate = date('Y-m-01');
            $toDate  = date('Y-m-t');
            $query->whereBetween('tanggal', [$fromDate, $toDate]);
        }
    
        // Get all products and group by user (salesperson) then by bill_number
        $salesData = $query->get()
            ->groupBy('user_id')
            ->map(function ($userGroup) use ($canViewProfit) {
                $user = $userGroup->first()->user;
                
                $bills = $userGroup->groupBy('bill_number')->map(function ($billGroup) use ($canViewProfit) {
                    $billInfo = [
                        'bill_number'  => $billGroup->first()->bill_number,
                        'customer_name'=> $billGroup->first()->customer->nama,
                        'date'         => $billGroup->first()->tanggal,
                        'items'        => [],
                        'bill_total'   => 0,
                    ];

                    if ($canViewProfit) {
                        $billInfo['bill_profit'] = 0;
                    }
    
                    foreach ($billGroup as $item) {
                        
                        $product = $item->product ?? Product::find($item->product_id);
                        
                        // Get cost price (default 0 if product or cost_price missing)
                        $costPrice = $item->cost_price ?? 0;
                        
                        $profit = ($item->price - $costPrice) * $item->qty;
                        if ($profit < 0) {
                            $profit = 0;
                        }

                        $lineItem = [
                            'product_name' => $item->product->nama,
                            'qty'          => $item->qty,
                            'price'        => $item->price,
                            'total'        => $item->total,
                        ];

                        if ($canViewProfit) {
                            $lineItem['cost_price'] = $costPrice;
                            $lineItem['profit'] = $profit;
                        }
    
                        $billInfo['items'][] = $lineItem;
    
                        $billInfo['bill_total'] += $item->total;
                        if ($canViewProfit) {
                            $billInfo['bill_profit'] += $profit;
                        }
                    }
    
                    return $billInfo;
                })->values();

                $salesperson = [
                    'user_id'      => $user->id,
                    'user_name'    => $user->name,
                    'bills'        => $bills,
                    'total_sales'  => $bills->sum('bill_total'),
                ];

                if ($canViewProfit) {
                    $salesperson['total_profit'] = $bills->sum('bill_profit');
                }
                
                return $salesperson;
            })
            ->values();
    
        // Get bill numbers from the current time period
        $billNumbers = $query->pluck('bill_number')->unique()->toArray();
    
        // Calculate due amounts
        $dueAmounts = collect([]);
        $receiveAmounts = collect([]);
        $otherPayments = collect([]);
        
        if (!empty($billNumbers)) {
            try {
                $ledgers = Ledger::with('customer')
                    ->whereIn('bill_number', $billNumbers)
                    ->get();
        
                if ($ledgers->isNotEmpty()) {
        
                    // ====== DUE AMOUNTS ======
                    $dueAmounts = $ledgers->groupBy('customer_id')
                        ->map(function ($customerLedgers) {
                            $customer = $customerLedgers->first()->customer;
                            if (!$customer) return null;
        
                            $bills = $customerLedgers->groupBy('bill_number')->map(function ($billLedgers) {
                                $billNumber = $billLedgers->first()->bill_number;
                                $billAmount = $billLedgers->first()->bill_amount ?? 0;
                                $totalPaid  = $billLedgers->sum('amount_paid');
                                $dueAmount  = $billAmount - $totalPaid;
        
                                return [
                                    'bill_number' => $billNumber,
                                    'bill_amount' => $billAmount,
                                    'amount_paid' => $totalPaid,
                                    'due_amount'  => $dueAmount
                                ];
                            })->filter(function ($bill) {
                                return $bill['due_amount'] > 0; // due only
                            })->values();
        
                            if ($bills->isEmpty()) return null;
        
                            $totalDue = $bills->sum('due_amount');
        
                            return [
                                'customer_id'   => $customer->id,
                                'customer_name' => $customer->nama,
                                'bills'         => $bills,
                                'total_due'     => $totalDue
                            ];
                        })
                        ->filter(function ($customer) {
                            return $customer !== null && $customer['total_due'] > 0;
                        })
                        ->values();
        
                    // ====== RECEIVE AMOUNTS ======
                    $receiveAmounts = $ledgers->groupBy('customer_id')
                        ->map(function ($customerLedgers) {
                            $customer = $customerLedgers->first()->customer;
                            if (!$customer) return null;
                    
                            $bills = $customerLedgers->groupBy('bill_number')->map(function ($billLedgers) {
                                $billNumber = $billLedgers->first()->bill_number;
                                $billAmount = $billLedgers->first()->bill_amount ?? 0;
                                $totalPaid  = $billLedgers->sum('amount_paid');
                                $receiveAmt = $totalPaid - $billAmount;
                    
                                return [
                                    'bill_number'     => $billNumber,
                                    'bill_amount'     => $billAmount,
                                    'amount_paid'     => $totalPaid,
                                    'receive_balance' => $receiveAmt
                                ];
                            })->filter(function ($bill) {
                                return $bill['receive_balance'] > 0;
                            })->values();
                    
                            if ($bills->isEmpty()) return null;
                    
                            $totalReceive = $bills->sum('receive_balance');
                    
                            return [
                                'customer_id'   => $customer->id,
                                'customer_name' => $customer->nama,
                                'bills'         => $bills,
                                'total_receive' => $totalReceive
                            ];
                        })
                        ->filter(function ($customer) {
                            return $customer !== null && $customer['total_receive'] > 0;
                        })
                        ->values();
                }
            } catch (\Exception $e) {
                \Log::error('Error fetching due/receive amounts: ' . $e->getMessage());
            }
        }
    
        // ====== FETCH OTHER PAYMENTS (NO BILL NUMBER) ======
        // Independent of sale orders: a salesperson may only have ledger collections
        // in the date range (no bills), and those must still appear on this page.
        try {
            $otherPaymentsQuery = Ledger::with(['customer', 'salesman', 'paymentSplits'])
                ->where('amount_paid', '>', 0)
                ->where(function ($q) {
                    $q->whereNull('bill_number')->orWhere('bill_number', '');
                });

            LedgerHelper::applyDateFilter($otherPaymentsQuery, $fromDate, $toDate);

            if ($request->has('salesperson') && !empty($request->salesperson)) {
                $otherPaymentsQuery->where('salesman_id', $request->salesperson);
            } else {
                $otherPaymentsQuery->whereNotNull('salesman_id');
            }

            $otherPaymentsData = $otherPaymentsQuery->get();

            if ($otherPaymentsData->isNotEmpty()) {
                $userNamesMap = [];
                foreach ($salesData as $sp) {
                    $userNamesMap[$sp['user_id']] = $sp['user_name'];
                }

                $missingNameIds = $otherPaymentsData->pluck('salesman_id')
                    ->unique()
                    ->filter(function ($id) use ($userNamesMap) {
                        return !empty($id) && !isset($userNamesMap[$id]);
                    });

                if ($missingNameIds->isNotEmpty()) {
                    $userNamesMap += User::whereIn('id', $missingNameIds)
                        ->pluck('name', 'id')
                        ->toArray();
                }

                $otherPayments = $otherPaymentsData->groupBy('salesman_id')
                    ->map(function ($salesmanLedgers) use ($userNamesMap) {
                        $first = $salesmanLedgers->first();
                        $salesmanId = $first->salesman_id;
                        $salesmanName = $userNamesMap[$salesmanId]
                            ?? optional($first->salesman)->name
                            ?? 'Unknown';

                        $payments = $salesmanLedgers->groupBy('customer_id')->map(function ($customerLedgers) {
                            $customer = $customerLedgers->first()->customer;
                            if (!$customer) return null;

                            $transactions = $customerLedgers->map(function ($ledger) {
                                $received = 0;
                                $splits = PaymentHelper::splitsForLedger($ledger);
                                if ($splits->isNotEmpty()) {
                                    foreach ($splits as $split) {
                                        if (!PaymentHelper::isAdjustMethod($split->payment_method ?? '')) {
                                            $received += (float) $split->amount;
                                        }
                                    }
                                } else {
                                    $received = (float) $ledger->amount_paid;
                                }

                                return [
                                    'transaction_date' => $ledger->transaction_date,
                                    'amount_paid'      => $received,
                                    'description'      => $ledger->description ?? null,
                                    'payment_method'   => $ledger->payment_method ?? null
                                ];
                            })->filter(function ($tx) {
                                return (float) $tx['amount_paid'] > 0;
                            })->values();

                            if ($transactions->isEmpty()) {
                                return null;
                            }

                            $totalAmount = $transactions->sum('amount_paid');

                            return [
                                'customer_id'   => $customer->id,
                                'customer_name' => $customer->nama,
                                'transactions'  => $transactions,
                                'total_amount'  => $totalAmount
                            ];
                        })
                        ->filter(function ($payment) {
                            return $payment !== null;
                        })
                        ->values();

                        if ($payments->isEmpty()) return null;

                        $totalPayments = $payments->sum('total_amount');

                        return [
                            'salesman_id'    => $salesmanId,
                            'salesman_name'  => $salesmanName,
                            'customers'      => $payments ?? null,
                            'total_payments' => $totalPayments
                        ];
                    })
                    ->filter(function ($salesman) {
                        return $salesman !== null && $salesman['total_payments'] > 0;
                    })
                    ->values();

                // Show a card only when the salesperson has ledger collections but no bills.
                // People with neither sale orders nor ledger entries stay hidden.
                $existingUserIds = $salesData->pluck('user_id')->map(function ($id) {
                    return (int) $id;
                })->all();

                foreach ($otherPayments as $group) {
                    $sid = (int) $group['salesman_id'];
                    if ($sid && !in_array($sid, $existingUserIds, true)) {
                        $card = [
                            'user_id'            => $sid,
                            'user_name'          => $group['salesman_name'],
                            'bills'              => [],
                            'total_sales'        => 0,
                            'has_other_payments' => true,
                        ];
                        if ($canViewProfit) {
                            $card['total_profit'] = 0;
                        }
                        $salesData->push($card);
                        $existingUserIds[] = $sid;
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error fetching other payments: ' . $e->getMessage());
        }

        // ====== CASH / ONLINE PAYMENT SUMMARY (same sources as Payment Received) ======
        $paymentSummary = [
            'rows' => [],
            'cash_total' => 0,
            'online_total' => 0,
            'grand_total' => 0,
        ];

        try {
            $summaryMap = [];
            $paymentsById = Payment::all()->keyBy('id');
            $methodLabels = PaymentHelper::methodLabels();
            $salespersonFilter = ($request->has('salesperson') && !empty($request->salesperson))
                ? $request->salesperson
                : null;

            $addToSummary = function ($paymentMethod, $accountId, $amount) use (&$summaryMap, $paymentsById, $methodLabels) {
                $amount = (float) $amount;
                if ($amount <= 0) {
                    return;
                }

                $paymentMethod = $paymentMethod ?: 'cash';
                if (PaymentHelper::isAdjustMethod($paymentMethod)) {
                    return;
                }

                $groupKey = $paymentMethod === 'cash'
                    ? 'cash'
                    : $paymentMethod . ':' . ($accountId ?: 'none');

                $accountLabel = 'Cash';
                if ($paymentMethod !== 'cash') {
                    $payment = $accountId && isset($paymentsById[$accountId])
                        ? $paymentsById[$accountId]
                        : null;
                    $accountLabel = $payment
                        ? $payment->displayLabel()
                        : ('Account #' . ($accountId ?: '—'));
                }

                $methodLabel = isset($methodLabels[$paymentMethod])
                    ? $methodLabels[$paymentMethod]
                    : ucfirst(str_replace('_', ' ', $paymentMethod));

                if (!isset($summaryMap[$groupKey])) {
                    $summaryMap[$groupKey] = [
                        'method' => $paymentMethod,
                        'method_label' => $methodLabel,
                        'account_label' => $accountLabel,
                        'is_cash' => $paymentMethod === 'cash',
                        'count' => 0,
                        'total' => 0,
                    ];
                }

                $summaryMap[$groupKey]['count']++;
                $summaryMap[$groupKey]['total'] += $amount;
            };

            // Sale-order payments (pending + approved) in the filtered date range
            $orderQuery = PendingOrder::with('paymentSplits')
                ->where('total_paid', '>', 0)
                ->whereIn('status', ['pending', 'approved'])
                ->whereDate('tanggal', '>=', $fromDate)
                ->whereDate('tanggal', '<=', $toDate);

            if ($salespersonFilter) {
                $orderQuery->where('user_id', $salespersonFilter);
            }

            foreach ($orderQuery->get() as $order) {
                $splits = $order->paymentSplits;
                if ($splits->isEmpty() && $order->payment_method) {
                    $splits = collect([(object) [
                        'payment_method' => $order->payment_method,
                        'payment_account' => $order->payment_account,
                        'amount' => $order->total_paid,
                    ]]);
                }

                foreach ($splits as $split) {
                    $addToSummary(
                        $split->payment_method,
                        $split->payment_account,
                        $split->amount
                    );
                }
            }

            // Standalone ledger collections (no bill) — reuse same date/salesperson scope
            $ledgerSummaryQuery = Ledger::query()
                ->where('amount_paid', '>', 0)
                ->where(function ($q) {
                    $q->whereNull('bill_number')->orWhere('bill_number', '');
                });

            LedgerHelper::applyDateFilter($ledgerSummaryQuery, $fromDate, $toDate);

            if ($salespersonFilter) {
                $ledgerSummaryQuery->where('salesman_id', $salespersonFilter);
            } else {
                $ledgerSummaryQuery->whereNotNull('salesman_id');
            }

            foreach ($ledgerSummaryQuery->with('paymentSplits')->get() as $ledger) {
                $splits = PaymentHelper::splitsForLedger($ledger);
                if ($splits->isEmpty()) {
                    continue;
                }
                foreach ($splits as $split) {
                    $addToSummary(
                        $split->payment_method,
                        $split->payment_account,
                        $split->amount
                    );
                }
            }

            $rows = array_values($summaryMap);
            usort($rows, function ($a, $b) {
                if ($a['method'] === $b['method']) {
                    return strcmp($a['account_label'], $b['account_label']);
                }
                return strcmp($a['method'], $b['method']);
            });

            $cashTotal = 0;
            $onlineTotal = 0;
            foreach ($rows as $row) {
                if (!empty($row['is_cash'])) {
                    $cashTotal += $row['total'];
                } else {
                    $onlineTotal += $row['total'];
                }
            }

            $paymentSummary = [
                'rows' => $rows,
                'cash_total' => $cashTotal,
                'online_total' => $onlineTotal,
                'grand_total' => $cashTotal + $onlineTotal,
            ];
        } catch (\Exception $e) {
            \Log::error('Error building payment summary: ' . $e->getMessage());
        }

        // ====== DISCOUNT / RETURN ADJUSTMENTS ======
        $discountAmounts = collect([]);
        $returnAmounts = collect([]);

        try {
            $salespersonFilter = ($request->has('salesperson') && !empty($request->salesperson))
                ? $request->salesperson
                : null;

            $pushAdjust = function ($type, $customerName, $amount, $label = null) use (&$discountAmounts, &$returnAmounts) {
                $amount = (float) $amount;
                if ($amount <= 0) {
                    return;
                }
                $row = [
                    'customer_name' => $customerName ?: 'Unknown',
                    'label' => $label,
                    'amount' => round($amount, 2),
                ];
                if ($type === 'return') {
                    $returnAmounts->push($row);
                } else {
                    $discountAmounts->push($row);
                }
            };

            $adjustOrderQuery = PendingOrder::with(['customer', 'paymentSplits'])
                ->whereIn('status', ['pending', 'approved'])
                ->whereDate('tanggal', '>=', $fromDate)
                ->whereDate('tanggal', '<=', $toDate);

            if ($salespersonFilter) {
                $adjustOrderQuery->where('user_id', $salespersonFilter);
            }

            foreach ($adjustOrderQuery->get() as $order) {
                $customerName = optional($order->customer)->nama ?: 'Unknown';
                $billLabel = $order->bill_number ? ('Bill #' . $order->bill_number) : null;
                foreach ($order->paymentSplits as $split) {
                    $method = $split->payment_method ?? '';
                    if ($method === 'discount' || $method === 'return') {
                        $pushAdjust($method, $customerName, $split->amount, $billLabel);
                    }
                }
            }

            $adjustLedgerQuery = Ledger::with(['customer', 'paymentSplits'])
                ->where(function ($q) {
                    $q->whereNull('bill_number')->orWhere('bill_number', '');
                });
            LedgerHelper::applyDateFilter($adjustLedgerQuery, $fromDate, $toDate);

            if ($salespersonFilter) {
                $adjustLedgerQuery->where('salesman_id', $salespersonFilter);
            } else {
                $adjustLedgerQuery->whereNotNull('salesman_id');
            }

            foreach ($adjustLedgerQuery->get() as $ledger) {
                $customerName = optional($ledger->customer)->nama ?: 'Unknown';
                $billLabel = !empty($ledger->bill_number) ? ('Bill #' . $ledger->bill_number) : null;
                $splits = PaymentHelper::splitsForLedger($ledger);
                foreach ($splits as $split) {
                    $method = $split->payment_method ?? '';
                    if ($method === 'discount' || $method === 'return') {
                        $pushAdjust($method, $customerName, $split->amount, $billLabel);
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error fetching discount/return amounts: ' . $e->getMessage());
        }
    
        return response()->json([
            'data' => $salesData,
            'due_amounts' => $dueAmounts,
            'receive_amounts' => $receiveAmounts,
            'other_payments' => $otherPayments,
            'payment_summary' => $paymentSummary,
            'discount_amounts' => $discountAmounts->values(),
            'return_amounts' => $returnAmounts->values(),
        ]);
    }


    public function apiProductsOut(Request $request)
    {
        $query = Product_Keluar::query();
        
        // Handle date filtering
        if ($request->has('date') && !empty($request->date)) {
            // Predefined date ranges from dropdown
            $dates = explode('/', $request->date);
            $fromDate = $dates[0]; // Start date
            $toDate = $dates[1];   // End date
            
            $query->whereBetween('tanggal', [$fromDate, $toDate]);
        } 
        elseif ($request->has('from_date') && $request->has('to_date') && 
                !empty($request->from_date) && !empty($request->to_date)) {
            // Custom date range from date inputs
            $query->whereBetween('tanggal', [$request->from_date, $request->to_date]);
        }
        
        // Get filtered results and group by bill number
        $products = $query->get()
            ->groupBy('bill_number')
            ->map(function ($group) {
                $first = $group->first();
                $first->total = $group->sum('total'); // Add grand total here
                return $first;
            })
            ->sortByDesc('id')
            ->values();
            
        return DataTables::of($products)
            ->addColumn('products_name', function ($product) {
                return $product->product->nama;
            })
            ->addColumn('customer_name', function ($product) {
                return $product->customer->nama;
            })
            ->addColumn('user_name', function ($product) {
                return $product->user->name;
            })
            ->addColumn('action', function($product) {
                $bill = addslashes($product->bill_number);
                $viewBtn = '<a onclick="viewBill(\''. $bill .'\')" class="btn btn-primary btn-xs"><i class="fa fa-eye"></i> View Bill</a>';
            
                if (auth()->check() && auth()->user()->role === 'admin') {
                    $editBtn = '<a onclick="editForm(\''. $bill .'\')" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-edit"></i> Edit</a>';
                    $deleteBtn = '<a onclick="deleteData(\''. $bill .'\')" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i> Delete</a>';
                    return $viewBtn . ' ' . $editBtn . ' ' . $deleteBtn;
                }
            
                return $viewBtn;
            })
            ->rawColumns(['products_name', 'customer_name', 'action'])
            ->make(true);
    }
    
    
    public function searchByDate(Request $request)
    {
        if (!$request->has('date') || !str_contains($request->date, '/')) {
            return response()->json(['error' => 'Invalid date format.'], 400);
        }
    
        [$date1, $date2] = explode('/', $request->date);
    
        // Filter records by date before fetching
        $products = Product_Keluar::whereBetween('tanggal', [$date1, $date2])
            ->get()
            ->groupBy('bill_number')
            ->map(function ($group) {
                $first = $group->first();
                $first->total = $group->sum('total');
                return $first;
            })
            ->sortByDesc('id')
            ->values();
    
        return datatables()->of($products)
            ->addColumn('products_name', fn($product) => optional($product->product)->nama)
            ->addColumn('customer_name', fn($product) => optional($product->customer)->nama)
            ->addColumn('action', function ($product) {
                $bill = addslashes($product->bill_number);
                return '<a onclick="viewBill(\''. $bill .'\')" class="btn btn-primary btn-xs"><i class="fa fa-eye"></i> View Bill</a> ' .
                       '<a onclick="editForm(\''. $bill .'\')" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-edit"></i> Edit</a> ' .
                       '<a onclick="deleteData(\''. $bill .'\')" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i> Delete</a>';
            })
            ->rawColumns(['products_name','customer_name','action'])
            ->make(true);
    }

    // public function getBillData($bill_number)
    // {
    //     $billItems = Product_Keluar::where('bill_number', $bill_number)->get();
    
    //     if ($billItems->isEmpty()) {
    //         return response()->json(['error' => 'Bill not found'], 404);
    //     }
    
    //     $customerName = $billItems->first()->customer->nama;
    //     $date = $billItems->first()->tanggal;
    
    //     $productInfo = $billItems->map(function($item) {
    //         return [
    //             'product_name' => $item->product->nama,
    //             'category_name' => $item->product->category->name ?? null
    //         ];
    //     });
    
    //     return response()->json([
    //         'date' => $date,
    //         'bill_number' => $bill_number,
    //         'customer_name' => $customerName,
    //         'products' => $productInfo,
    //         'items' => $billItems
    //     ]);
    // }
    
    /**
     * Next bill number: Muhammad Ali → MA101, MA102, ...
     */
    public function nextBillNumber(Request $request)
    {
        $userId = $request->query('user_id', auth()->id());
        $billNumber = BillNumberHelper::nextForUser($userId);

        if (!$billNumber) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        return response()->json(['bill_number' => $billNumber]);
    }

    public function getBillData($bill_number)
    {
        $billItems = Product_Keluar::where('bill_number', $bill_number)
            ->with(['product.category', 'customer'])
            ->get();
            
        // get old ledger entry for this bill
        $oldLedger = Ledger::where('bill_number', $bill_number)->first();
        $amount_paid = $oldLedger ? $oldLedger->amount_paid : 0;

        if ($billItems->isEmpty()) {
            return response()->json(['error' => 'Bill not found'], 404);
        }
        
        $customerName = $billItems->first()->customer->nama;
        $userName = $billItems->first()->user->name;
        $date = $billItems->first()->tanggal;
        
        $itemsWithCategory = $billItems->map(function($item) {
            $itemArray = $item->toArray();
    
            $itemArray['category_name'] = $item->product->category->name ?? null;
            
            return $itemArray;
        });
        
        $productInfo = $billItems->map(function($item) {
            return [
                'product_name' => $item->product->nama,
                'category_name' => $item->product->category->name ?? null
            ];
        });
        
        return response()->json([
            'date' => $date,
            'bill_number' => $bill_number,
            'customer_name' => $customerName,
            'user_name' => $userName,
            'products' => $productInfo,
            'items' => $itemsWithCategory,
            'amount_paid' => $amount_paid
        ]);
    }

    public function getSaleReport(Request $request)
    {
        // $filter = $request->input('date');
        
        // $users = User::orderBy('name','ASC')
        //     ->get()
        //     ->pluck('name','id');
        
        // $from_date = $request->input('from_date');
        // $to_date = $request->input('to_date');
        
        // if(!empty($filter)){
        //     if (!$request->has('date') || !str_contains($filter, '/')) {
        //         return response()->json(['error' => 'Invalid date format.'], 400);
        //     }
        
        //     [$date1, $date2] = explode('/', $filter);
            
        //     $todaySale = Product_Keluar::whereBetween('tanggal', [$date1, $date2])->sum('total');
        //     $monthSale = Product_Keluar::whereMonth('tanggal', now()->month)
        //                     ->whereYear('tanggal', now()->year)
        //                     ->sum('total');
            
        //     // You can calculate total cost and profit if needed
        //     $totalCost = 0;
        //     $totalProfit = 0;
        // }elseif(!empty($from_date && $to_date)){
        
        //     $todaySale = Product_Keluar::whereBetween('tanggal', [$from_date, $to_date])->sum('total');
        //     $monthSale = Product_Keluar::whereMonth('tanggal', now()->month)
        //                     ->whereYear('tanggal', now()->year)
        //                     ->sum('total');
            
        //     // You can calculate total cost and profit if needed
        //     $totalCost = 0;
        //     $totalProfit = 0;
            
        // }else{
        //     $todaySale = Product_Keluar::whereDate('tanggal', today())->sum('total');
        //     $monthSale = Product_Keluar::whereMonth('tanggal', now()->month)
        //                     ->whereYear('tanggal', now()->year)
        //                     ->sum('total');
            
        //     // You can calculate total cost and profit if needed
        //     $totalCost = 0;
        //     $totalProfit = 0;
        // }
        
        
    
        // return view('sale_reports.index', compact('todaySale', 'monthSale', 'totalCost', 'totalProfit','users'));
        
        $filter = $request->input('date');
        $from_date = $request->input('from_date');
        $to_date = $request->input('to_date');
    
        $query = Product_Keluar::with('product');
    
        // ✅ Apply filter conditions
        if (!empty($filter)) {
            if (!str_contains($filter, '/')) {
                return response()->json(['error' => 'Invalid date format.'], 400);
            }
            [$date1, $date2] = explode('/', $filter);
            $query->whereBetween('tanggal', [$date1, $date2]);
    
        } elseif (!empty($from_date) && !empty($to_date)) {
            $query->whereBetween('tanggal', [$from_date, $to_date]);
    
        } else {
            // ✅ Default filter → entire current month
            $query->whereMonth('tanggal', now()->month)
                  ->whereYear('tanggal', now()->year);
        }
    
        // ✅ Today Sale Logic
        if (!empty($filter) || (!empty($from_date) && !empty($to_date))) {
            // When filter applied → use filtered total
            $todaySale = $query->sum('total');
        } else {
            // When no filter → show only today's sale
            $todaySale = Product_Keluar::whereDate('tanggal', today())->sum('total');
        }
    
        // ✅ Cost & Profit (Always calculated ✅)
        $records = $query->get();
    
        $totalCost = $records->sum(function ($item) {
            return ($item->cost_price * $item->qty);
        });
    
        $totalProfit = $records->sum(function ($item) {
            return $item->total - ($item->cost_price * $item->qty);
        });
    
        // ✅ Monthly Sale (independent)
        $monthSale = Product_Keluar::whereMonth('tanggal', now()->month)
                        ->whereYear('tanggal', now()->year)
                        ->sum('total');
    
        $users = User::orderBy('name', 'ASC')->pluck('name', 'id');
    
        return view('sale_reports.index', compact('todaySale', 'monthSale', 'totalCost', 'totalProfit', 'users'));

    }


    public function exportProductKeluarAll()
    {
        $product_keluar = Product_Keluar::all();
        $pdf = PDF::loadView('product_keluar.productKeluarAllPDF',compact('product_keluar'));
        return $pdf->download('product_out.pdf');
    }

    public function exportProductKeluar($id)
    {
        $product_keluar = Product_Keluar::findOrFail($id);
        $pdf = PDF::loadView('product_keluar.productKeluarPDF', compact('product_keluar'));
        return $pdf->download($product_keluar->id.'_product_out.pdf');
    }

    public function exportExcel()
    {
        return (new ExportProdukKeluar)->download('product_keluar.xlsx');
    }

    public function getProductsByCategory($categoryId)
    {
        // Return a list (not id=>name object) so JS keeps SQL A-Z order.
        // JSON objects with numeric keys are re-sorted by id in browsers.
        // Priority: Clip → Wedge → everything else, then A-Z within each group.
        $products = Product::where('category_id', $categoryId)
            ->orderByRaw("CASE
                WHEN nama LIKE '%Clip%' THEN 1
                WHEN nama LIKE '%Wedge%' THEN 2
                ELSE 3
            END")
            ->orderBy('nama', 'ASC')
            ->get(['id', 'nama']);

        return response()->json($products);
    }

    /** Fill missing/zero cost from products table before save. */
    protected function normalizeCostPrices(Request $request)
    {
        $productIds = $request->input('product_id', []);
        $costs = $request->input('cost_price', []);
        $normalized = [];

        foreach ($productIds as $index => $productId) {
            $value = isset($costs[$index]) ? $costs[$index] : null;

            if ($value === null || $value === '' || !is_numeric($value) || (float) $value <= 0) {
                $product = Product::find($productId);
                $value = $product ? ($product->cost_price ?? 0) : 0;
            }

            $normalized[$index] = $value;
        }

        $request->merge(['cost_price' => $normalized]);
    }

}
