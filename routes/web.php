<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PendingOrderController;
use App\Http\Controllers\ProductMasukController;
use App\Http\Controllers\ProductKeluarController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

Route::get('/', function () {
	return view('auth.login');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::get('/sale_report', 'ProductKeluarController@getSaleReport')->name('sale_report');
Route::get('/track_product_sale', 'ProductKeluarController@TrackProductSale')->name('track_product_sale');

//COST PRICE
Route::get('/product-cost-price/{id}', [ProductKeluarController::class, 'getProductCostPrice']);

Route::get('dashboard', function () {
	return view('layouts.master');
});

Route::group(['middleware' => 'auth'], function () {
	Route::resource('categories', 'CategoryController');
	Route::get('/apiCategories', 'CategoryController@apiCategories')->name('api.categories');
	Route::get('/exportCategoriesAll', 'CategoryController@exportCategoriesAll')->name('exportPDF.categoriesAll');
	Route::get('/exportCategoriesAllExcel', 'CategoryController@exportExcel')->name('exportExcel.categoriesAll');
	Route::get('categories/{id}/products', [CategoryController::class, 'getProducts'])->name('categories.products');


	Route::resource('customers', 'CustomerController');
	Route::get('/apiCustomers', 'CustomerController@apiCustomers')->name('api.customers');
	Route::post('/importCustomers', 'CustomerController@ImportExcel')->name('import.customers');
	Route::get('/exportCustomersAll', 'CustomerController@exportCustomersAll')->name('exportPDF.customersAll');
	Route::get('/exportCustomersAllExcel', 'CustomerController@exportExcel')->name('exportExcel.customersAll');

	Route::resource('sales', 'SaleController');
	Route::get('/apiSales', 'SaleController@apiSales')->name('api.sales');
	Route::post('/importSales', 'SaleController@ImportExcel')->name('import.sales');
	Route::get('/exportSalesAll', 'SaleController@exportSalesAll')->name('exportPDF.salesAll');
	Route::get('/exportSalesAllExcel', 'SaleController@exportExcel')->name('exportExcel.salesAll');

	Route::resource('suppliers', 'SupplierController');
	Route::get('/apiSuppliers', 'SupplierController@apiSuppliers')->name('api.suppliers');
	Route::post('/importSuppliers', 'SupplierController@ImportExcel')->name('import.suppliers');
	Route::get('/exportSupplierssAll', 'SupplierController@exportSuppliersAll')->name('exportPDF.suppliersAll');
	Route::get('/exportSuppliersAllExcel', 'SupplierController@exportExcel')->name('exportExcel.suppliersAll');

	Route::resource('products', 'ProductController')->middleware('role');;
	Route::get('/apiProducts', 'ProductController@apiProducts')->name('api.products');

	Route::resource('productsOut', 'ProductKeluarController');
	Route::get('/apiProductsOut', 'ProductKeluarController@apiProductsOut')->name('api.productsOut');
	Route::get('/exportProductKeluarAll', 'ProductKeluarController@exportProductKeluarAll')->name('exportPDF.productKeluarAll');
	Route::get('/exportProductKeluarAllExcel', 'ProductKeluarController@exportExcel')->name('exportExcel.productKeluarAll');
	Route::get('/exportProductKeluar/{id}', 'ProductKeluarController@exportProductKeluar')->name('exportPDF.productKeluar');
	Route::get('/products-by-category/{categoryId}', [ProductKeluarController::class, 'getProductsByCategory']);
	
	Route::get('/salesperson_sales_track', 'ProductKeluarController@SalespersonSalesTrack')->name('salesperson_sales_track');
	Route::get('/api_track_sales', 'ProductKeluarController@apiTrackSales')->name('api.apiTrackSales');


	Route::resource('productsIn', 'ProductMasukController');
	Route::get('/apiProductsIn', 'ProductMasukController@apiProductsIn')->name('api.productsIn');
	Route::get('/productsIn-group/{billNumber}', 'ProductMasukController@getGroupData')->name('productsIn.groupData');
	Route::post('/productsIn-group/delete', 'ProductMasukController@destroyGroup')->name('productsIn.destroyGroup');
	Route::get('/exportProductMasukAll', 'ProductMasukController@exportProductMasukAll')->name('exportPDF.productMasukAll');
	Route::get('/exportProductMasukAllExcel', 'ProductMasukController@exportExcel')->name('exportExcel.productMasukAll');
	Route::get('/exportProductMasuk/{id}', 'ProductMasukController@exportProductMasuk')->name('exportPDF.productMasuk');
	Route::get('products-by-category/{categoryId}', [ProductMasukController::class, 'getProductsByCategory'])->name('products.byCategory');


	Route::resource('user', 'UserController');
	Route::get('/apiUser', 'UserController@apiUsers')->name('api.users');
	Route::get('/bill-data/{bill_number}', [ProductKeluarController::class, 'getBillData']);
	Route::get('/api/next-bill-number', [ProductKeluarController::class, 'nextBillNumber'])->name('api.nextBillNumber');
    Route::put('productsOut/{bill_number}', 'ProductKeluarController@update')->name('productsOut.update');
    
    Route::get('/ledgers-by-customer/{id}', [ProductKeluarController::class, 'getByCustomer']);
    
    Route::resource('ledger', 'LedgerController');
	Route::get('/apiLedger', 'LedgerController@apiLedger')->name('api.ledger');
    
    //exportproduct
	Route::get('/exportProductAll', 'ProductController@exportProductAll')->name('exportPDF.productAll');
	Route::get('/exportProductAllExcel', 'ProductController@exportExcel')->name('exportExcel.productAll');
    Route::resource('ledger', 'LedgerController');
    Route::get('api/ledger', 'LedgerController@apiLedger')->name('api.ledger');
    
    // New PDF export route
    Route::get('ledger/export/pdf', 'LedgerController@exportPDF')->name('ledger.exportPDF');

    // Pending sale orders (staff → admin approval)
    Route::get('pending-orders', 'PendingOrderController@index')->name('pending-orders.index');
    Route::get('my-sale-orders', 'PendingOrderController@staffIndex')->name('pending-orders.staff');
    Route::get('api/pending-orders', 'PendingOrderController@apiPending')->name('api.pendingOrders');
    Route::get('api/my-pending-orders', 'PendingOrderController@apiMyPending')->name('api.myPendingOrders');
    Route::get('api/pending-orders/count', 'PendingOrderController@count')->name('api.pendingOrders.count');
    Route::get('api/my-pending-orders/updates', 'PendingOrderController@staffUpdates')->name('api.myPendingOrders.updates');
    Route::get('pending-orders/{id}/receipt/download', 'PendingOrderController@downloadReceipt')->name('pending-orders.receipt.download');
    Route::get('pending-orders/{id}/receipt', 'PendingOrderController@receipt')->name('pending-orders.receipt');
    Route::get('pending-orders/{id}', 'PendingOrderController@show')->name('pending-orders.show');
    Route::post('pending-orders', 'PendingOrderController@store')->name('pending-orders.store');
    Route::put('pending-orders/{id}', 'PendingOrderController@update')->name('pending-orders.update');
    Route::post('pending-orders/{id}/approve', 'PendingOrderController@approve')->name('pending-orders.approve');
    Route::post('pending-orders/{id}/reject', 'PendingOrderController@reject')->name('pending-orders.reject');
    Route::delete('pending-orders/{id}', 'PendingOrderController@destroy')->name('pending-orders.destroy');

    // Admin: payment received by account
    Route::get('payment-received', 'PaymentReceivedController@index')->name('payment-received.index');

    // Admin: account cash book (opening + in/out history)
    Route::get('account-ledgers', 'AccountLedgerController@index')->name('account-ledgers.index');
    Route::post('account-ledgers/opening', 'AccountLedgerController@opening')->name('account-ledgers.opening');
    Route::post('account-ledgers/out', 'AccountLedgerController@out')->name('account-ledgers.out');
    Route::post('account-ledgers/in', 'AccountLedgerController@in')->name('account-ledgers.in');
    Route::put('account-ledgers/{id}', 'AccountLedgerController@update')->name('account-ledgers.update');
    Route::delete('account-ledgers/{id}', 'AccountLedgerController@destroy')->name('account-ledgers.destroy');

    // Admin: supplier ledger (opening + purchases + payments)
    Route::get('supplier-ledgers', 'SupplierLedgerController@index')->name('supplier-ledgers.index');
    Route::post('supplier-ledgers/opening', 'SupplierLedgerController@opening')->name('supplier-ledgers.opening');
    Route::post('supplier-ledgers/payment', 'SupplierLedgerController@payment')->name('supplier-ledgers.payment');
    Route::delete('supplier-ledgers/{id}', 'SupplierLedgerController@destroy')->name('supplier-ledgers.destroy');

    // Admin: manage payment options (EasyPaisa / JazzCash / Bank)
    Route::get('payments', 'PaymentController@index')->name('payments.index');
    Route::get('api/payments', 'PaymentController@apiPayments')->name('api.payments');
    Route::post('payments', 'PaymentController@store')->name('payments.store');
    Route::get('payments/{id}/edit', 'PaymentController@edit')->name('payments.edit');
    Route::put('payments/{id}', 'PaymentController@update')->name('payments.update');
    Route::patch('payments/{id}', 'PaymentController@update');
    Route::delete('payments/{id}', 'PaymentController@destroy')->name('payments.destroy');

    // Admin: sale order product price ranges (Spacer/Clip NH & STS)
    Route::get('price-ranges', 'ProductPriceRangeController@index')->name('price-ranges.index');
    Route::put('price-ranges', 'ProductPriceRangeController@update')->name('price-ranges.update');

});
