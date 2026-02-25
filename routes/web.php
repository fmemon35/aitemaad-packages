<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CustomerBalanceController;
use App\Http\Controllers\CustomerLedgerReportController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\VendorPurchaseController;
use App\Http\Controllers\VendorPaymentController;
use App\Http\Controllers\VendorPurchaseOrderController;
use App\Http\Controllers\VendorLedgerController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (LOGIN / WELCOME)
|--------------------------------------------------------------------------
*/

// Welcome / Landing Page
Route::get('/', function () {
    return view('auth.welcome');
})->name('welcome');


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
| In sab pages par sidebar + navbar load hoga
*/

Route::middleware(['auth'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | CUSTOMERS
    |--------------------------------------------------------------------------
    */
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers');
    Route::post('/customers/store', [CustomerController::class, 'store'])->name('customers.store');
    Route::post('/customers/update', [CustomerController::class, 'update'])->name('customers.update');

    /*
    |--------------------------------------------------------------------------
    | CUSTOMER PAYMENTS
    |--------------------------------------------------------------------------
    */
    Route::get('/customer-payments', [PaymentController::class, 'customer_payments'])
        ->name('customer-payments');

    Route::get('/get-customer-balance/{id}', [PaymentController::class, 'getCustomerBalance'])
        ->name('get.customer.balance');

    Route::post('/customer-payment/store', [PaymentController::class, 'storeCustomerPayment'])
        ->name('customer.payment.store');

  Route::delete('/customer-payment/delete/{id}', 
    [PaymentController::class, 'deletePayment']
)->name('customer.payment.delete');
   Route::get(
    '/customer-balance-ajax/{customer}',
    [PaymentController::class, 'getCustomerBalance']
)->name('customer.balance.ajax');

Route::get(
    '/customer/{id}/last-sales',
    [PaymentController::class, 'getLastSales']
)->name('customer.last.sales');
    /*
    |--------------------------------------------------------------------------
    | DAILY REPORTS
    |--------------------------------------------------------------------------
    */
    Route::get('/daily-payments', [PaymentController::class, 'dailyPayments'])
        ->name('daily.payments');

    Route::get('/daily-sales', [PaymentController::class, 'dailySales'])
        ->name('daily.sales');





Route::get('/database-backup', [BackupController::class, 'backup'])
    ->name('database.backup');
    /*
    |--------------------------------------------------------------------------
    | PRODUCTS
    |--------------------------------------------------------------------------
    */
    Route::get('/products', [ProductsController::class, 'index'])->name('products');
    Route::post('/products/store', [ProductsController::class, 'store'])->name('products.store');
    Route::post('/products/update', [ProductsController::class, 'update'])->name('products.update');

    /*
    |--------------------------------------------------------------------------
    | SALES
    |--------------------------------------------------------------------------
    */
    Route::get('sale/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('sale/store', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sale/edit/{id}', [SaleController::class, 'edit'])->name('sales.edit');
    Route::post('/sale/update/{id}', [SaleController::class, 'update'])->name('sales.update');

    Route::get('/sale/print/{id}', [SaleController::class, 'printPanel'])
        ->name('sale.print.panel');

    Route::get('/print/{type}/{id}', [SaleController::class, 'print'])
        ->name('print.document');

    Route::delete('sale/delete/{id}', [SaleController::class, 'destroy'])
        ->name('sale.delete');

    /*
    |--------------------------------------------------------------------------
    | CUSTOMER BALANCE & LEDGER
    |--------------------------------------------------------------------------
    */
    Route::get('/customer-balance', [CustomerBalanceController::class, 'index'])
        ->name('customer.balance');

    Route::get('/customer-ledger/{customer}', [CustomerBalanceController::class, 'ledger'])
        ->name('customer.ledger');

    Route::get('/customer-ledger-report', [CustomerLedgerReportController::class, 'index'])
        ->name('customer.ledger.report');

    Route::get('/fetch-customer-ledger', [CustomerLedgerReportController::class, 'fetchCustomerLedger'])
        ->name('fetch.customer.ledger');

    /*
    |-------
    |Expense
    |-------  
    */
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses/store', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/expenses/report', [ExpenseController::class, 'report'])->name('expenses.report');  
    Route::post('/expenses/update', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::post('/expenses/delete', [ExpenseController::class, 'destroy'])->name('expenses.delete');

    Route::get('/quotation/create', [QuotationController::class,'create'])->name('quotations.create');
Route::post('/quotation/store', [QuotationController::class,'store'])->name('quotations.store');
Route::get('/quotation/print/{id}', [QuotationController::class,'print'])->name('quotations.print');
Route::get('/quotations', [QuotationController::class,'index'])->name('quotations.index');
Route::delete('/quotation/delete/{id}', [QuotationController::class,'destroy'])->name('quotations.delete');
Route::get('/quotation/print-panel/{id}', [QuotationController::class, 'printPanel'])
    ->name('quotations.print.panel');
Route::post('/quotation/convert-to-sale/{id}', [QuotationController::class, 'convertToSale'])
    ->name('quotations.convert.sale');
Route::get('/quotations/edit/{id}',
    [QuotationController::class,'edit'])
    ->name('quotations.edit');

Route::post('/quotations/update',
    [QuotationController::class,'update'])
    ->name('quotations.update');

/* ================= VENDORS ================= */
Route::get('/vendors', [VendorController::class, 'index'])->name('vendors.index');
Route::post('/vendors/store', [VendorController::class, 'store'])->name('vendors.store');
Route::delete('/vendors/{id}', [VendorController::class, 'destroy'])->name('vendors.delete');
Route::post('/vendors/update',[VendorController::class,'update'])
    ->name('vendors.update');

/* ================= PURCHASE ================= */
Route::get('/vendor-purchases', [VendorPurchaseController::class, 'index'])->name('vendor.purchases.index');
Route::get('/vendor-purchases/create', [VendorPurchaseController::class, 'create'])->name('vendor.purchases.create');
Route::post('/vendor-purchases/store', [VendorPurchaseController::class, 'store'])->name('vendor.purchases.store');
Route::delete('/vendor-purchases/{id}', [VendorPurchaseController::class, 'destroy'])->name('vendor.purchases.delete');
Route::get('/vendor-purchases/{id}', [VendorPurchaseController::class, 'show']);
/* ================= PAYMENTS ================= */
Route::post('/vendor-payments/store', [VendorPaymentController::class, 'store'])->name('vendor.payments.store');
Route::delete('/vendor-payments/{id}', [VendorPaymentController::class, 'destroy'])->name('vendor.payments.delete');

/* ================= VENDOR PAYMENTS ================= */
Route::get('/vendor-payments', [VendorPaymentController::class, 'index'])->name('vendor.payments.index');
Route::get('/vendor-payments/create', [VendorPaymentController::class, 'create'])->name('vendor.payments.create');



/* ================= PURCHASE ORDERS ================= */
Route::get('/vendor-purchase-orders', [VendorPurchaseOrderController::class, 'index'])->name('vendor.po.index');
Route::get('/vendor-purchase-orders/create', [VendorPurchaseOrderController::class, 'create'])->name('vendor.po.create');
Route::post('/vendor-purchase-orders/store', [VendorPurchaseOrderController::class, 'store'])->name('vendor.po.store');
Route::delete('/vendor-purchase-orders/{id}', [VendorPurchaseOrderController::class, 'destroy'])->name('vendor.po.delete');
Route::get(
    '/vendor-purchase-orders/{id}/print',
    [VendorPurchaseOrderController::class, 'print']
)->name('vendor.po.print');

/* ================= VENDOR LEDGER ================= */
Route::get('/vendor-ledger', [VendorLedgerController::class, 'index'])
    ->name('vendor.ledger.index');

});
// Edit page open
Route::get('/vendor-po/edit/{id}',
    [VendorPurchaseOrderController::class,'edit'])
    ->name('vendor-po.edit');

// Update save
Route::post('/vendor-po/update',
    [VendorPurchaseOrderController::class,'update'])
    ->name('vendor-po.update');

require __DIR__.'/auth.php';