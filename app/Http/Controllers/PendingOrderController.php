<?php

namespace App\Http\Controllers;

use App\Category;
use App\Customer;
use App\Helpers\AccountLedgerHelper;
use App\Helpers\PaymentHelper;
use App\Helpers\ReceiptHelper;
use App\Ledger;
use App\Payment;
use App\PendingOrder;
use App\PendingOrderItem;
use App\PendingOrderPayment;
use App\Product;
use App\Product_Keluar;
use App\ProductPriceRange;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class PendingOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function isAdmin()
    {
        return Auth::user()->role === 'admin';
    }

    protected function isStaffLike()
    {
        return in_array(Auth::user()->role, ['staff', 'hafiz'], true);
    }

    protected function abortUnlessAdmin()
    {
        if (!$this->isAdmin()) {
            abort(401, 'Unauthorized');
        }
    }

    protected function abortUnlessStaffLike()
    {
        if (!$this->isStaffLike() && !$this->isAdmin()) {
            abort(401, 'Unauthorized');
        }
    }

    /**
     * Payment methods + active accounts from payments table.
     * Cash has no account list; wallets/banks come from DB.
     */
    protected function paymentOptions()
    {
        return PaymentHelper::paymentOptions();
    }

    /**
     * Admin: pending orders list page.
     */
    public function index()
    {
        $this->abortUnlessAdmin();

        $categories = Category::ordered()->pluck('name', 'id');
        $products = Product::orderBy('nama', 'ASC')->pluck('nama', 'id');
        $customers = Customer::orderBy('nama', 'ASC')->pluck('nama', 'id');
        $paymentOptions = $this->paymentOptions();

        return view('pending_orders.admin_index', compact('categories', 'products', 'customers', 'paymentOptions'));
    }

    /**
     * Staff: my sale orders page.
     */
    public function staffIndex()
    {
        $this->abortUnlessStaffLike();

        $categories = Category::ordered()->pluck('name', 'id');
        $products = Product::orderBy('nama', 'ASC')->pluck('nama', 'id');
        $customers = Customer::orderBy('nama', 'ASC')->pluck('nama', 'id');
        $paymentOptions = $this->paymentOptions();

        return view('pending_orders.staff_index', compact('categories', 'products', 'customers', 'paymentOptions'));
    }

    /**
     * Pending count for sidebar badge.
     */
    public function count()
    {
        $this->abortUnlessAdmin();

        $latest = PendingOrder::pending()->orderBy('id', 'desc')->first(['id', 'bill_number']);

        return response()->json([
            'count' => PendingOrder::pending()->count(),
            'latest_id' => $latest ? $latest->id : null,
            'latest_bill' => $latest ? $latest->bill_number : null,
        ]);
    }

    /**
     * Staff poll: orders approved/rejected since last check.
     */
    public function staffUpdates(Request $request)
    {
        $this->abortUnlessStaffLike();

        $since = $request->input('since');
        $updates = collect();

        if ($since) {
            $updates = PendingOrder::where('user_id', Auth::id())
                ->where('updated_at', '>', $since)
                ->whereIn('status', ['approved', 'rejected'])
                ->orderBy('updated_at', 'desc')
                ->get(['id', 'bill_number', 'status'])
                ->map(function ($order) {
                    return [
                        'id' => $order->id,
                        'bill_number' => $order->bill_number,
                        'status' => $order->status,
                    ];
                });
        }

        return response()->json([
            'updates' => $updates,
            'server_time' => now()->toIso8601String(),
        ]);
    }

    /**
     * Admin DataTables feed.
     */
    public function apiPending(Request $request)
    {
        $this->abortUnlessAdmin();

        $query = PendingOrder::with(['customer', 'user'])
            ->orderBy('id', 'desc');

        if ($request->has('status') && $request->status !== '' && $request->status !== null) {
            $query->where('status', $request->status);
        } else if (!$request->has('status')) {
            $query->where('status', 'pending');
        }

        return DataTables::of($query)
            ->addColumn('customer_name', function ($order) {
                return optional($order->customer)->nama;
            })
            ->addColumn('salesperson_name', function ($order) {
                return optional($order->user)->name;
            })
            ->filterColumn('customer_name', function ($query, $keyword) {
                $query->whereHas('customer', function ($q) use ($keyword) {
                    $q->where('nama', 'like', '%' . $keyword . '%');
                });
            })
            ->filterColumn('salesperson_name', function ($query, $keyword) {
                $query->whereHas('user', function ($q) use ($keyword) {
                    $q->where('name', 'like', '%' . $keyword . '%');
                });
            })
            ->orderColumn('customer_name', function ($query, $order) {
                $direction = strtolower($order) === 'desc' ? 'desc' : 'asc';
                $query->orderByRaw(
                    '(select nama from customers where customers.id = pending_orders.customer_id limit 1) ' . $direction
                );
            })
            ->orderColumn('salesperson_name', function ($query, $order) {
                $direction = strtolower($order) === 'desc' ? 'desc' : 'asc';
                $query->orderByRaw(
                    '(select name from users where users.id = pending_orders.user_id limit 1) ' . $direction
                );
            })
            ->addColumn('action', function ($order) {
                $html = '<a onclick="viewPending(' . $order->id . ')" class="btn btn-primary btn-xs"><i class="fa fa-eye"></i> View</a> ';

                if ($order->status === 'pending' || $order->status === 'approved') {
                    $html .= '<a onclick="editPending(' . $order->id . ')" class="btn btn-warning btn-xs"><i class="fa fa-edit"></i> Edit</a> ';
                }

                if ($order->status === 'pending') {
                    $html .= '<a onclick="approvePending(' . $order->id . ')" class="btn btn-success btn-xs"><i class="fa fa-check"></i> Approve</a> ';
                    $html .= '<a onclick="rejectPending(' . $order->id . ')" class="btn btn-danger btn-xs"><i class="fa fa-times"></i> Reject</a>';
                }

                return $html;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Staff/hafiz: own orders for a date range (defaults to today).
     */
    public function apiMyPending(Request $request)
    {
        $this->abortUnlessStaffLike();

        $from = $request->input('from_date', date('Y-m-d'));
        $to = $request->input('to_date', date('Y-m-d'));

        $query = PendingOrder::with(['customer', 'user'])
            ->where('user_id', Auth::id())
            ->whereDate('tanggal', '>=', $from)
            ->whereDate('tanggal', '<=', $to)
            ->orderBy('id', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $canMutate = Auth::user()->role !== 'hafiz';
        $statusMap = [
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
        ];

        $data = $query->get()->map(function ($order) use ($canMutate, $statusMap) {
            $tone = isset($statusMap[$order->status]) ? $statusMap[$order->status] : 'default';

            return [
                'id' => $order->id,
                'bill_number' => $order->bill_number,
                'customer_name' => optional($order->customer)->nama,
                'grand_total' => $order->grand_total,
                'tanggal' => $order->tanggal,
                'status' => $order->status,
                'status_label' => '<span class="label label-' . $tone . '">' . ucfirst($order->status) . '</span>',
                'can_edit' => $canMutate && $order->status === 'pending',
                'can_cancel' => $canMutate && $order->status === 'pending',
            ];
        })->values();

        return response()->json(['data' => $data]);
    }

    /**
     * Show a pending order (JSON for view/edit modals).
     */
    public function show($id)
    {
        $order = PendingOrder::with([
            'items.product',
            'items.category',
            'customer',
            'user',
            'paymentSplits',
        ])->findOrFail($id);

        if (!$this->canAccessOrder($order)) {
            abort(401, 'Unauthorized');
        }

        $items = $order->items->map(function ($item) {
            return [
                'category_id' => $item->category_id,
                'category_name' => optional($item->category)->name,
                'product_id' => $item->product_id,
                'product_name' => optional($item->product)->nama,
                'qty' => $item->qty,
                'cost_price' => $item->cost_price,
                'price' => $item->price,
                'total' => $item->total,
            ];
        });

        $paymentSplits = $this->paymentSplitsForOrder($order);

        return response()->json([
            'id' => $order->id,
            'bill_number' => $order->bill_number,
            'customer_id' => $order->customer_id,
            'customer_name' => optional($order->customer)->nama,
            'customer_phone' => optional($order->customer)->telepon,
            'customer_address' => optional($order->customer)->alamat,
            'user_id' => $order->user_id,
            'salesperson_name' => optional($order->user)->name,
            'tanggal' => $order->tanggal,
            'total_paid' => $order->total_paid,
            'payment_method' => $order->payment_method,
            'payment_account' => $order->payment_account,
            'payment_splits' => $paymentSplits,
            'payment_received_label' => $this->paymentSplitsLabel($paymentSplits),
            'grand_total' => $order->grand_total,
            'status' => $order->status,
            'rejection_reason' => $order->rejection_reason,
            'items' => $items,
            // used by Print / Share buttons
            'whatsapp_url' => ReceiptHelper::whatsappUrl($order),
            'receipt_url' => url('pending-orders/' . $order->id . '/receipt'),
            'download_url' => url('pending-orders/' . $order->id . '/receipt/download'),
        ]);
    }

    /**
     * Thermal receipt page (print / share).
     * Layout: resources/views/pending_orders/receipt.blade.php
     * Helpers: app/Helpers/ReceiptHelper.php
     * Tips: docs/thermal-print-tips.txt
     */
    public function receipt($id)
    {
        $order = ReceiptHelper::getOrder($id);

        if (!$this->canAccessOrder($order)) {
            abort(401, 'Unauthorized');
        }

        $paymentText = ReceiptHelper::paymentText($order);
        $balance = ReceiptHelper::balance($order);
        $whatsappUrl = ReceiptHelper::whatsappUrl($order);
        $downloadUrl = url('pending-orders/' . $order->id . '/receipt/download');

        return view('pending_orders.receipt', compact(
            'order',
            'paymentText',
            'balance',
            'whatsappUrl',
            'downloadUrl'
        ));
    }

    /**
     * Download receipt as PDF.
     */
    public function downloadReceipt($id)
    {
        $order = ReceiptHelper::getOrder($id);

        if (!$this->canAccessOrder($order)) {
            abort(401, 'Unauthorized');
        }

        $paymentText = ReceiptHelper::paymentText($order);
        $balance = ReceiptHelper::balance($order);

        $pdf = \PDF::loadView('pending_orders.receipt_pdf', compact(
            'order',
            'paymentText',
            'balance'
        ));

        // Narrow page like thermal paper
        $pdf->setPaper([0, 0, 226.77, 841.89], 'portrait'); // ~80mm wide

        $fileName = 'receipt-' . $order->bill_number . '.pdf';

        return $pdf->download($fileName);
    }

    /**
     * Staff create pending sale order.
     */
    public function store(Request $request)
    {
        $this->abortUnlessStaffLike();

        $this->normalizeCostPrices($request);

        $this->validate($request, [
            'bill_number' => 'required',
            'product_id' => 'required|array',
            'product_id.*' => 'required|exists:products,id',
            'qty' => 'required|array',
            'qty.*' => 'required|numeric|min:0.01',
            'customer_id' => 'required|exists:customers,id',
            'tanggal' => 'required|date',
            'cost_price' => 'required|array',
            'cost_price.*' => 'required|numeric',
            'price' => 'required|array',
            'price.*' => 'required|numeric',
            'total' => 'required|array',
            'total.*' => 'required|numeric',
            'total_paid' => 'required|numeric',
            'pay_method' => 'nullable|array',
            'pay_method.*' => 'nullable|string|in:cash,easypaisa,jazzcash,bank_account,discount,return',
            'pay_account' => 'nullable|array',
            'pay_amount' => 'nullable|array',
            'pay_amount.*' => 'nullable|numeric|min:0',
            'category_id' => 'required|array',
            'category_id.*' => 'required',
        ]);

        $paymentResult = $this->parseAndValidatePaymentSplits($request);
        if (!empty($paymentResult['error'])) {
            return response()->json([
                'success' => false,
                'message' => $paymentResult['error'],
            ], 422);
        }
        $paymentSplits = $paymentResult['splits'];
        $totalPaid = $paymentResult['total_paid'];

        $billNumber = $request->bill_number;

        if (PendingOrder::where('bill_number', $billNumber)->where('status', 'pending')->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Bill number already exists in pending orders.',
            ], 422);
        }

        if (Product_Keluar::where('bill_number', $billNumber)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Bill number already exists in sale orders.',
            ], 422);
        }

        $stockErrors = $this->collectStockErrors($request->product_id, $request->qty);
        if (!empty($stockErrors)) {
            return response()->json([
                'success' => false,
                'message' => 'Stock validation failed',
                'errors' => $stockErrors,
            ], 400);
        }

        $priceErrors = $this->collectPriceRangeErrors($request->product_id, $request->price);
        if (!empty($priceErrors)) {
            return response()->json([
                'success' => false,
                'message' => implode("\n", $priceErrors),
            ], 422);
        }

        $grandTotal = 0;
        foreach ($request->total as $lineTotal) {
            $grandTotal += (float) $lineTotal;
        }

        $primary = $this->primaryPaymentSplit($paymentSplits);

        DB::beginTransaction();
        try {
            $order = PendingOrder::create([
                'bill_number' => $billNumber,
                'customer_id' => $request->customer_id,
                'user_id' => Auth::id(),
                'tanggal' => $request->tanggal,
                'total_paid' => $totalPaid,
                'payment_method' => $primary ? $primary['payment_method'] : null,
                'payment_account' => $primary ? $primary['payment_account'] : null,
                'grand_total' => $grandTotal,
                'status' => 'pending',
            ]);

            foreach ($request->product_id as $index => $productId) {
                PendingOrderItem::create([
                    'pending_order_id' => $order->id,
                    'category_id' => $request->category_id[$index],
                    'product_id' => $productId,
                    'qty' => $request->qty[$index],
                    'cost_price' => $request->cost_price[$index],
                    'price' => $request->price[$index],
                    'total' => $request->total[$index],
                ]);
            }

            $this->syncPaymentSplits($order, $paymentSplits);
            AccountLedgerHelper::syncFromPendingOrder($order);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create pending order.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Sale order submitted for admin approval.',
        ]);
    }

    /**
     * Update pending order (owner staff or admin).
     * Pending: full edit. Approved: payment method + total paid only (after delivery).
     */
    public function update(Request $request, $id)
    {
        $order = PendingOrder::findOrFail($id);

        if (!$this->canEditOrder($order)) {
            abort(401, 'Unauthorized');
        }

        // Approved orders: payment-only edit (admin only for now).
        if ($order->status === 'approved') {
            if (!$this->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only admin can edit payment after approval.',
                ], 403);
            }
            return $this->updateApprovedPayment($request, $order);
        }

        if (!$order->isPending()) {
            return response()->json([
                'success' => false,
                'message' => 'Only pending or approved orders can be edited.',
            ], 422);
        }

        $this->normalizeCostPrices($request);

        $this->validate($request, [
            'bill_number' => 'required',
            'product_id' => 'required|array',
            'product_id.*' => 'required|exists:products,id',
            'qty' => 'required|array',
            'qty.*' => 'required|numeric|min:0.01',
            'customer_id' => 'required|exists:customers,id',
            'tanggal' => 'required|date',
            'cost_price' => 'required|array',
            'cost_price.*' => 'required|numeric',
            'price' => 'required|array',
            'price.*' => 'required|numeric',
            'total' => 'required|array',
            'total.*' => 'required|numeric',
            'total_paid' => 'required|numeric',
            'pay_method' => 'nullable|array',
            'pay_method.*' => 'nullable|string|in:cash,easypaisa,jazzcash,bank_account,discount,return',
            'pay_account' => 'nullable|array',
            'pay_amount' => 'nullable|array',
            'pay_amount.*' => 'nullable|numeric|min:0',
            'category_id' => 'required|array',
            'category_id.*' => 'required',
        ]);

        $paymentResult = $this->parseAndValidatePaymentSplits($request);
        if (!empty($paymentResult['error'])) {
            return response()->json([
                'success' => false,
                'message' => $paymentResult['error'],
            ], 422);
        }
        $paymentSplits = $paymentResult['splits'];
        $totalPaid = $paymentResult['total_paid'];

        $billNumber = $request->bill_number;

        $billTaken = PendingOrder::where('bill_number', $billNumber)
            ->where('status', 'pending')
            ->where('id', '!=', $order->id)
            ->exists();

        if ($billTaken || Product_Keluar::where('bill_number', $billNumber)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Bill number already exists.',
            ], 422);
        }

        $stockErrors = $this->collectStockErrors($request->product_id, $request->qty);
        if (!empty($stockErrors)) {
            return response()->json([
                'success' => false,
                'message' => 'Stock validation failed',
                'errors' => $stockErrors,
            ], 400);
        }

        $priceErrors = $this->collectPriceRangeErrors($request->product_id, $request->price);
        if (!empty($priceErrors)) {
            return response()->json([
                'success' => false,
                'message' => implode("\n", $priceErrors),
            ], 422);
        }

        $grandTotal = 0;
        foreach ($request->total as $lineTotal) {
            $grandTotal += (float) $lineTotal;
        }

        $primary = $this->primaryPaymentSplit($paymentSplits);

        DB::beginTransaction();
        try {
            $order->update([
                'bill_number' => $billNumber,
                'customer_id' => $request->customer_id,
                'tanggal' => $request->tanggal,
                'total_paid' => $totalPaid,
                'payment_method' => $primary ? $primary['payment_method'] : null,
                'payment_account' => $primary ? $primary['payment_account'] : null,
                'grand_total' => $grandTotal,
            ]);

            // Staff cannot reassign salesperson; keep original user_id
            $order->items()->delete();

            foreach ($request->product_id as $index => $productId) {
                PendingOrderItem::create([
                    'pending_order_id' => $order->id,
                    'category_id' => $request->category_id[$index],
                    'product_id' => $productId,
                    'qty' => $request->qty[$index],
                    'cost_price' => $request->cost_price[$index],
                    'price' => $request->price[$index],
                    'total' => $request->total[$index],
                ]);
            }

            $this->syncPaymentSplits($order, $paymentSplits);
            AccountLedgerHelper::syncFromPendingOrder($order);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update pending order.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pending order updated.',
        ]);
    }

    /**
     * After approval: payment method + total paid only (products/stock already posted).
     * Admin-only for now. To enable staff later:
     * 1) Show Edit for approved in apiMyPending()
     * 2) Remove the isAdmin() guard in update() for approved status
     * 3) Allow approved in staff_index editPending() status check
     */
    protected function updateApprovedPayment(Request $request, PendingOrder $order)
    {
        $this->validate($request, [
            'total_paid' => 'required|numeric',
            'pay_method' => 'nullable|array',
            'pay_method.*' => 'nullable|string|in:cash,easypaisa,jazzcash,bank_account,discount,return',
            'pay_account' => 'nullable|array',
            'pay_amount' => 'nullable|array',
            'pay_amount.*' => 'nullable|numeric|min:0',
        ]);

        $paymentResult = $this->parseAndValidatePaymentSplits($request);
        if (!empty($paymentResult['error'])) {
            return response()->json([
                'success' => false,
                'message' => $paymentResult['error'],
            ], 422);
        }
        $paymentSplits = $paymentResult['splits'];
        $totalPaid = $paymentResult['total_paid'];
        $primary = $this->primaryPaymentSplit($paymentSplits);

        DB::beginTransaction();
        try {
            $order->update([
                'total_paid' => $totalPaid,
                'payment_method' => $primary ? $primary['payment_method'] : null,
                'payment_account' => $primary ? $primary['payment_account'] : null,
            ]);

            $this->syncPaymentSplits($order, $paymentSplits);

            Ledger::where('bill_number', $order->bill_number)->update([
                'amount_paid' => $totalPaid,
            ]);

            AccountLedgerHelper::syncFromPendingOrder($order);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update payment.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment updated.',
        ]);
    }

    /**
     * Admin approve → product_keluar + stock + ledger.
     */
    public function approve($id)
    {
        $this->abortUnlessAdmin();

        $order = PendingOrder::with('items')->findOrFail($id);

        if (!$order->isPending()) {
            return response()->json([
                'success' => false,
                'message' => 'Order is not pending.',
            ], 422);
        }

        if (Product_Keluar::where('bill_number', $order->bill_number)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Bill number already exists in sale orders.',
            ], 422);
        }

        $productIds = $order->items->pluck('product_id')->all();
        $qtys = $order->items->pluck('qty')->all();
        $stockErrors = $this->collectStockErrors($productIds, $qtys);

        if (!empty($stockErrors)) {
            return response()->json([
                'success' => false,
                'message' => 'Stock validation failed',
                'errors' => $stockErrors,
            ], 400);
        }

        DB::beginTransaction();
        try {
            $grandTotal = 0;

            foreach ($order->items as $item) {
                $costPrice = $this->resolveCostPrice($item->product_id, $item->cost_price);

                Product_Keluar::create([
                    'bill_number' => $order->bill_number,
                    'product_id' => $item->product_id,
                    'customer_id' => $order->customer_id,
                    'user_id' => $order->user_id,
                    'qty' => $item->qty,
                    'cost_price' => $costPrice,
                    'price' => $item->price,
                    'total' => $item->total,
                    'tanggal' => $order->tanggal,
                ]);

                $product = Product::findOrFail($item->product_id);
                $product->qty -= $item->qty;
                $product->save();

                $grandTotal += (float) $item->total;
            }

            Ledger::create([
                'customer_id' => $order->customer_id,
                'salesman_id' => $order->user_id,
                'bill_number' => $order->bill_number,
                'bill_amount' => $grandTotal,
                'amount_paid' => $order->total_paid,
                'transaction_date' => $order->tanggal,
            ]);

            $order->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'grand_total' => $grandTotal,
            ]);

            // Keep account cash book in sync (no double count if already posted on save)
            AccountLedgerHelper::syncFromPendingOrder($order->fresh('paymentSplits'));

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Approval failed: ' . $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order approved and added to sale orders.',
        ]);
    }

    /**
     * Admin reject.
     */
    public function reject(Request $request, $id)
    {
        $this->abortUnlessAdmin();

        $order = PendingOrder::findOrFail($id);

        if (!$order->isPending()) {
            return response()->json([
                'success' => false,
                'message' => 'Order is not pending.',
            ], 422);
        }

        $order->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_reason' => $request->input('rejection_reason'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Order rejected.',
        ]);
    }

    /**
     * Staff cancel own pending order.
     */
    public function destroy($id)
    {
        $order = PendingOrder::findOrFail($id);

        if (!$order->isPending()) {
            return response()->json([
                'success' => false,
                'message' => 'Only pending orders can be cancelled.',
            ], 422);
        }

        if (!$this->canEditOrder($order)) {
            abort(401, 'Unauthorized');
        }

        $order->items()->delete();
        $order->paymentSplits()->delete();
        $order->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pending order cancelled.',
        ]);
    }

    protected function canAccessOrder(PendingOrder $order)
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->isStaffLike() && (int) $order->user_id === (int) Auth::id();
    }

    protected function canEditOrder(PendingOrder $order)
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->isStaffLike() && (int) $order->user_id === (int) Auth::id();
    }

    /**
     * Parse pay_method/pay_account/pay_amount arrays into validated splits.
     * Total Paid is the sum of split amounts.
     */
    protected function parseAndValidatePaymentSplits(Request $request)
    {
        return PaymentHelper::validatePaymentSplits(
            $request->input('pay_method', []),
            $request->input('pay_account', []),
            $request->input('pay_amount', [])
        );
    }

    protected function primaryPaymentSplit(array $splits)
    {
        foreach ($splits as $split) {
            if (!PaymentHelper::isAdjustMethod($split['payment_method'] ?? '')) {
                return $split;
            }
        }

        return !empty($splits) ? $splits[0] : null;
    }

    protected function syncPaymentSplits(PendingOrder $order, array $splits)
    {
        $order->paymentSplits()->delete();

        foreach ($splits as $split) {
            PendingOrderPayment::create([
                'pending_order_id' => $order->id,
                'payment_method' => $split['payment_method'],
                'payment_account' => $split['payment_account'],
                'amount' => $split['amount'],
            ]);
        }
    }

    /**
     * Prefer split rows; fall back to legacy single payment fields.
     */
    protected function paymentSplitsForOrder(PendingOrder $order)
    {
        $rows = $order->relationLoaded('paymentSplits')
            ? $order->paymentSplits
            : $order->paymentSplits()->get();

        if ($rows->count() > 0) {
            return $rows->map(function ($row) {
                return [
                    'payment_method' => $row->payment_method,
                    'payment_account' => $row->payment_account,
                    'amount' => (float) $row->amount,
                    'label' => $this->paymentReceivedLabel($row->payment_method, $row->payment_account),
                ];
            })->values()->all();
        }

        if ($order->payment_method && (float) $order->total_paid > 0) {
            return [[
                'payment_method' => $order->payment_method,
                'payment_account' => $order->payment_account,
                'amount' => (float) $order->total_paid,
                'label' => $this->paymentReceivedLabel($order->payment_method, $order->payment_account),
            ]];
        }

        return [];
    }

    protected function paymentSplitsLabel(array $splits)
    {
        if (empty($splits)) {
            return '';
        }

        $parts = [];
        foreach ($splits as $split) {
            $label = isset($split['label'])
                ? $split['label']
                : $this->paymentReceivedLabel($split['payment_method'], isset($split['payment_account']) ? $split['payment_account'] : null);
            $amount = isset($split['amount']) ? number_format((float) $split['amount'], 2) : '0.00';
            $parts[] = $label . ' (PKR ' . $amount . ')';
        }

        return implode(' + ', $parts);
    }

    protected function paymentReceivedLabel($method, $accountId)
    {
        $labels = [
            'cash' => 'Cash',
            'easypaisa' => 'EasyPaisa',
            'jazzcash' => 'JazzCash',
            'bank_account' => 'Bank Account',
            'discount' => 'Discount',
            'return' => 'Return',
        ];

        if (!$method) {
            return '';
        }

        $methodLabel = isset($labels[$method]) ? $labels[$method] : $method;

        if ($method === 'cash' || !$accountId) {
            return $methodLabel;
        }

        $payment = Payment::find($accountId);
        if (!$payment) {
            return $methodLabel;
        }

        return $methodLabel . ' → ' . $payment->displayLabel();
    }

    protected function collectStockErrors(array $productIds, array $qtys)
    {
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

        return $stockErrors;
    }

    // Check sale order prices against admin Price Ranges page
    protected function collectPriceRangeErrors(array $productIds, array $prices)
    {
        $errors = [];

        foreach ($productIds as $index => $productId) {
            $product = Product::find($productId);

            // Skip bad product id
            if (!$product) {
                continue;
            }

            // Price typed by salesperson for this product line
            if (!isset($prices[$index])) {
                continue;
            }
            $price = (float) $prices[$index];

            // Find matching range from DB (Spacer NH / Clip NH / etc.)
            $range = ProductPriceRange::findByProductName($product->nama);

            // Other products have no limit
            if (!$range) {
                continue;
            }

            $min = (float) $range->min_price;
            $max = (float) $range->max_price;

            // Out of range? Add error message
            if ($price < $min || $price > $max) {
                $errors[] = $product->nama . ': Price range (' . $min . ' to ' . $max . ') hai. Is se zyada/kam nahi lagayein.';
            }
        }

        return $errors;
    }

    /**
     * Staff hide cost price; empty/0 values would save wrong cost.
     * Fill missing or zero costs from the product record.
     */
    protected function normalizeCostPrices(Request $request)
    {
        $productIds = $request->input('product_id', []);
        $costs = $request->input('cost_price', []);
        $normalized = [];

        foreach ($productIds as $index => $productId) {
            $value = isset($costs[$index]) ? $costs[$index] : null;

            // 0 / empty / invalid → use product cost_price
            if ($value === null || $value === '' || !is_numeric($value) || (float) $value <= 0) {
                $product = Product::find($productId);
                $value = $product ? ($product->cost_price ?? 0) : 0;
            }

            $normalized[$index] = $value;
        }

        $request->merge(['cost_price' => $normalized]);
    }

    /** Use item cost, or product cost if item cost is missing/zero. */
    protected function resolveCostPrice($productId, $itemCost)
    {
        if ($itemCost !== null && $itemCost !== '' && is_numeric($itemCost) && (float) $itemCost > 0) {
            return (float) $itemCost;
        }

        $product = Product::find($productId);

        return $product ? (float) ($product->cost_price ?? 0) : 0;
    }
}
