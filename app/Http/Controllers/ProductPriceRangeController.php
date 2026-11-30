<?php

namespace App\Http\Controllers;

use App\ProductPriceRange;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductPriceRangeController extends Controller
{
    // User must be logged in
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Only admin can open this page
    private function checkAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(401, 'Unauthorized');
        }
    }

    // Show the Price Ranges page
    public function index()
    {
        $this->checkAdmin();

        // Get all rows from product_price_ranges table
        $ranges = ProductPriceRange::orderBy('id')->get();

        // Send data to the blade view
        return view('price_ranges.index', [
            'ranges' => $ranges,
        ]);
    }

    // Save Min / Max prices when admin clicks Save
    public function update(Request $request)
    {
        $this->checkAdmin();

        // Basic form validation
        $this->validate($request, [
            'ranges' => 'required|array',
            'ranges.*.min_price' => 'required|numeric|min:0',
            'ranges.*.max_price' => 'required|numeric|min:0',
        ]);

        // Loop each row coming from the form
        foreach ($request->ranges as $id => $row) {
            $range = ProductPriceRange::find($id);

            // Skip if id not found
            if (!$range) {
                continue;
            }

            $min = $row['min_price'];
            $max = $row['max_price'];

            // Min cannot be greater than Max
            if ($min > $max) {
                return redirect()->back()->with('error', $range->label . ': Min price max se zyada nahi ho sakti.');
            }

            // Save new values
            $range->min_price = $min;
            $range->max_price = $max;
            $range->save();
        }

        // Go back to page with success message
        return redirect()->route('price-ranges.index')->with('success', 'Price ranges updated.');
    }
}
