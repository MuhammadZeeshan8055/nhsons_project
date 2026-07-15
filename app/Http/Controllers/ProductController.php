<?php

namespace App\Http\Controllers;

use App\Exports\ExportProduct;
use App\Category;
use App\Product;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use PDF;

class ProductController extends Controller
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
    // public function index()
    // {
    //     $category = Category::orderBy('name', 'ASC')
    //         ->get()
    //         ->pluck('name', 'id');
    
    //     $products = Product::all();
    
    //     // Calculate total balance: harga * qty for each product
    //     $totalBalance = $products->sum(function($product) {
    //         return $product->harga * $product->qty;
    //     });
    
    //     return view('products.index', compact('category', 'products', 'totalBalance'));
    // }
    
    public function index()
    {
        // Get categories for dropdown or listing
        $category = Category::orderBy('name', 'ASC')->get()->pluck('name', 'id');
    
        // Get all products with their category relation
        $products = Product::with('category')->get();
    
        // Group products by category name (use 'Uncategorized' if no category)
        $groupedProducts = $products->groupBy(function ($product) {
            return $product->category ? $product->category->name : 'Uncategorized';
        });
    
        // Calculate total stock value per category
        $categoryBalances = [];
        foreach ($groupedProducts as $categoryName => $group) {
            $categoryBalances[$categoryName] = $group->sum(function ($product) {
                return $product->harga * $product->qty;
            });
        }
    
        // Total balance of all products
        $totalBalance = $products->sum(function ($product) {
            return $product->harga * $product->qty;
        });
    
        return view('products.index', compact(
            'category',
            'products',
            'groupedProducts',
            'categoryBalances',
            'totalBalance'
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
        $category = Category::orderBy('name','ASC')
            ->get()
            ->pluck('name','id');

        $this->validate($request , [
            'nama'          => 'required|string',
            'harga'         => 'required',
            'cost_price'         => 'required',
            'qty'           => 'required',
            // 'image'         => 'required',
            'category_id'   => 'required',
        ]);

        $input = $request->all();
        // $input['image'] = null;

        // if ($request->hasFile('image')){
        //     $input['image'] = '/upload/products/'.str_slug($input['nama'], '-').'.'.$request->image->getClientOriginalExtension();
        //     $request->image->move(public_path('/upload/products/'), $input['image']);
        // }

        Product::create($input);

        return view('products.index', compact('category'));

        // return response()->json([
        //     'success' => true,
        //     'message' => 'Products Created'
        // ]);

    }
    
    // public function exportProductAll()
    // {
    //     $product = Product::with('category')->get();
    //     $pdf = PDF::loadView('products.productAllPDF', compact('product'));
    //     return $pdf->download('product_stock.pdf');
    // }
    
    public function exportProductAll()
    {
        // Get products sorted by category name
        $product = Product::with('category')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->orderBy('categories.name', 'asc')
            ->orderBy('products.nama', 'asc')
            ->select('products.*')
            ->get();
        
        $pdf = PDF::loadView('products.productAllPDF', compact('product'));
        return $pdf->download('product_stock_by_category.pdf');
    }
    
    public function exportExcel()
    {
        return (new ExportProduct)->download('product.xlsx');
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
        $category = Category::orderBy('name','ASC')
            ->get()
            ->pluck('name','id');
        $product = Product::find($id);
        return $product;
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
        $category = Category::orderBy('name','ASC')
            ->get()
            ->pluck('name','id');

        $this->validate($request , [
            'nama'          => 'required|string',
            'harga'         => 'required',
            'qty'           => 'required',
//            'image'         => 'required',
            'category_id'   => 'required',
        ]);

        $input = $request->all();
        $produk = Product::findOrFail($id);

        // $input['image'] = $produk->image;

        // if ($request->hasFile('image')){
        //     if (!$produk->image == NULL){
        //         unlink(public_path($produk->image));
        //     }
        //     $input['image'] = '/upload/products/'.str_slug($input['nama'], '-').'.'.$request->image->getClientOriginalExtension();
        //     $request->image->move(public_path('/upload/products/'), $input['image']);
        // }

        $produk->update($input);

        return response()->json([
            'success' => true,
            'message' => 'Products Update'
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
        $product = Product::findOrFail($id);

        if (!$product->image == NULL){
            unlink(public_path($product->image));
        }

        Product::destroy($id);

        return response()->json([
            'success' => true,
            'message' => 'Products Deleted'
        ]);
    }

    public function apiProducts(Request $request)
    {
        $query = Product::query();
    
        // Filter products by category if a category_id is provided
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }
    
        return Datatables::of($query)
            ->addColumn('category_name', function ($product) {
                return $product->category->name; // Assuming a relationship exists
            })->addColumn('total', function ($product) {
                // multiply price * qty
                return $product->price * $product->qty;
            })
            ->addColumn('action', function ($product) {
                if (auth()->user()->role === 'admin') {
                    return 
                        (auth()->user()->email == 'usman.shani@nhsons.com' || auth()->user()->email == 'm.shoaib@nhsons.com' ? 
                            '<a onclick="editForm(' . $product->id . ')" class="btn btn-primary btn-xs">
                                <i class="glyphicon glyphicon-edit"></i> Edit
                            </a> ' 
                            : ''
                        ) .
                        '<a onclick="deleteData(' . $product->id . ')" class="btn btn-danger btn-xs">
                            <i class="glyphicon glyphicon-trash"></i> Delete
                        </a>';
                }
            })
            ->rawColumns(['category_name', 'action'])
            ->make(true);
    }


    // public function apiProducts(){
    //     $product = Product::all();

    //     return Datatables::of($product)
    //         ->addColumn('category_name', function ($product){
    //             return $product->category->name;
    //         })
    //         // ->addColumn('show_photo', function($product){
    //         //     if ($product->image == NULL){
    //         //         return 'No Image';
    //         //     }
    //         //     return '<img class="rounded-square" width="50" height="50" src="'. url($product->image) .'" alt="">';
    //         // })
    //         ->addColumn('action', function($product){
    //             return'<a onclick="editForm('. $product->id .')" class="btn btn-primary btn-xs"><i class="glyphicon glyphicon-edit"></i> Edit</a> ' .
    //                 '<a onclick="deleteData('. $product->id .')" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i> Delete</a>';
    //         })
    //         ->rawColumns(['category_name','show_photo','action'])->make(true);

    // }
}
