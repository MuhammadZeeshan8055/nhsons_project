<?php

namespace App\Http\Controllers;


use App\Exports\ExportProdukMasuk;
use App\Product;
use App\Product_Masuk;
use App\Supplier;
use App\Category;
use PDF;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;


class ProductMasukController extends Controller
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
    public function index()
    {
        $categories  = Category::orderBy('name', 'ASC')
            ->get()
            ->pluck('name', 'id');
        $products = Product::orderBy('nama', 'ASC')
            ->get()
            ->pluck('nama', 'id');

        $suppliers = Supplier::orderBy('nama', 'ASC')
            ->get()
            ->pluck('nama', 'id');

        $invoice_data = Product_Masuk::all();
        return view('product_masuk.index', compact('categories', 'products', 'suppliers', 'invoice_data'));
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
    // public function store(Request $request)
    // {
    //     $this->validate($request, [
    //         'product_id'     => 'required',
    //         'supplier_id'    => 'required',
    //         'qty'            => 'required|numeric',
    //         'price'          => 'required|numeric',
    //         'tanggal'        => 'required|date',
    //     ]);
    
    //     // Calculate total price
    //     $totalPrice = $request->qty * $request->price;
    
    //     Product_Masuk::create([
    //         'product_id'     => $request->product_id,
    //         'supplier_id'    => $request->supplier_id,
    //         'qty'            => $request->qty,
    //         'price'          => $request->price,
    //         'total_price'    => $totalPrice,
    //         'tanggal'        => $request->tanggal,
    //     ]);
    
    //     // Update product quantity
    //     $product = Product::findOrFail($request->product_id);
    //     $product->qty += $request->qty;
    //     $product->save();
        
    //     return redirect()->route('productsIn.index')->with('success', 'Products In Created Successfully');
   
    //     // return response()->json([
    //     //     'success'    => true,
    //     //     'message'    => 'Products In Created'
    //     // ]);
    // }
    
    public function store(Request $request)
    {
        $this->validate($request, [
            'product_id.*'   => 'required',
            'supplier_id'    => 'required',
            'qty.*'          => 'required|numeric',
            'price.*'        => 'required|numeric',
            'tanggal'        => 'required|date',
        ]);
    
        // Loop through each product
        foreach ($request->product_id as $index => $productId) {
            // Calculate total price for each product
            $totalPrice = $request->qty[$index] * $request->price[$index];
    
            Product_Masuk::create([
                'product_id'     => $productId,
                'supplier_id'    => $request->supplier_id,
                'qty'            => $request->qty[$index],
                'price'          => $request->price[$index],
                'total_price'    => $totalPrice,
                'tanggal'        => $request->tanggal,
            ]);
    
            // Update product quantity
            $product = Product::findOrFail($productId);
            $product->qty += $request->qty[$index];
            $product->save();
        }
        
        return redirect()->route('productsIn.index')->with('success', 'Products In Created Successfully');
    
        // return response()->json([
        //     'success'    => true,
        //     'message'    => 'Products In Created'
        // ]);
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
        $product_masuk = Product_Masuk::find($id);
        return $product_masuk;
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
        $this->validate($request, [
            'product_id'     => 'required',
            'supplier_id'    => 'required',
            'qty'            => 'required|numeric',
            'price'          => 'required|numeric',
            'tanggal'        => 'required|date',
        ]);
    
        // Calculate total price
        $request['total_price'] = $request->qty * $request->price;
    
        $product_masuk = Product_Masuk::findOrFail($id);
        $product_masuk->update($request->all());
    
        $product = Product::findOrFail($request->product_id);
        $product->qty += $request->qty;
        $product->save();
    
        return response()->json([
            'success'    => true,
            'message'    => 'Product In Updated'
        ]);
    }
    

    /**
     * Remove the specified resource from storage.
     * Accepts either a single row id, or supplier_id + tanggal to delete a whole group.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Product_Masuk::destroy($id);

        return response()->json([
            'success'    => true,
            'message'    => 'Products In Deleted'
        ]);
    }

    public function destroyGroup(Request $request)
    {
        $this->validate($request, [
            'supplier_id' => 'required|integer',
            'tanggal'     => 'required|date',
        ]);

        Product_Masuk::where('supplier_id', $request->supplier_id)
            ->whereDate('tanggal', $request->tanggal)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Purchase group deleted'
        ]);
    }

    public function apiProductsIn()
    {
        // Group purchases by supplier + date (same day / same supplier = one row)
        $groups = Product_Masuk::with('supplier')
            ->get()
            ->groupBy(function ($item) {
                return $item->supplier_id . '|' . $item->tanggal;
            })
            ->map(function ($group) {
                $first = $group->first();

                return (object) [
                    'id'            => $first->id,
                    'supplier_id'   => $first->supplier_id,
                    'supplier_name' => optional($first->supplier)->nama,
                    'tanggal'       => $first->tanggal,
                    'total'         => $group->sum(function ($row) {
                        return $row->total_price ?? ($row->qty * $row->price);
                    }),
                    'item_count'    => $group->count(),
                    'total_qty'     => $group->sum('qty'),
                ];
            })
            ->sortByDesc('tanggal')
            ->values();

        return Datatables::of($groups)->make(true);
    }

    /**
     * Return all product lines for a supplier + date group (for View modal).
     */
    public function getGroupData($supplierId, $tanggal)
    {
        $items = Product_Masuk::with(['product.category', 'supplier'])
            ->where('supplier_id', $supplierId)
            ->whereDate('tanggal', $tanggal)
            ->get();

        if ($items->isEmpty()) {
            return response()->json(['error' => 'Purchase group not found'], 404);
        }

        $first = $items->first();
        $mapped = $items->map(function ($item) {
            return [
                'id'            => $item->id,
                'product_id'    => $item->product_id,
                'product_name'  => optional($item->product)->nama,
                'category_name' => optional(optional($item->product)->category)->name,
                'qty'           => $item->qty,
                'price'         => $item->price,
                'total_price'   => $item->total_price ?? ($item->qty * $item->price),
            ];
        });

        return response()->json([
            'supplier_id'   => $first->supplier_id,
            'supplier_name' => optional($first->supplier)->nama,
            'tanggal'       => $first->tanggal,
            'grand_total'   => $mapped->sum('total_price'),
            'items'         => $mapped,
        ]);
    }

    public function exportProductMasukAll()
    {
        $product_masuk = Product_Masuk::all();
        $pdf = PDF::loadView('product_masuk.productMasukAllPDF', compact('product_masuk'));
        return $pdf->download('product_enter.pdf');
    }

    public function exportProductMasuk($id)
    {
        $product_masuk = Product_Masuk::findOrFail($id);
        $pdf = PDF::loadView('product_masuk.productMasukPDF', compact('product_masuk'));
        return $pdf->download($product_masuk->id . '_product_enter.pdf');
    }

    public function exportExcel()
    {
        return (new ExportProdukMasuk)->download('product_masuk.xlsx');
    }

    public function getProductsByCategory($categoryId)
    {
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
}
