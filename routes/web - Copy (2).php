<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CustomLoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CustomerBalanceController;
use App\Http\Controllers\CustomerLedgerReportController;
use Illuminate\Support\Facades\Auth;


//Customer
Route::get('/customers', [CustomerController::class, 'index'])->name('customers');
Route::post('/customers/store', [CustomerController::class, 'store'])->name('customers.store');
Route::post('/customers/update', [CustomerController::class, 'update'])->name('customers.update');

Route::get('/customer-payments', [PaymentController::class, 'customer_payments'])->name('customer-payments');
Route::get('/get-customer-balance/{id}', [PaymentController::class, 'getCustomerBalance'])->name('get.customer.balance');
Route::post('/customer-payment/store', [PaymentController::class, 'storeCustomerPayment'])->name('customer.payment.store');

Route::get('/daily-payments', [PaymentController::class, 'dailyPayments'])
    ->name('daily.payments');

Route::get('/daily-sales', [PaymentController::class, 'dailySales'])
    ->name('daily.sales');    

// PRODUCTS MODULE
Route::get('/products', [ProductsController::class, 'index'])->name('products');
Route::post('/products/store', [ProductsController::class, 'store'])->name('products.store');
Route::post('/products/update', [ProductsController::class, 'update'])->name('products.update');

//Route::get('/login', [AuthController::class, 'login'])->name('login');
//Route::get('login', [CustomLoginController::class, 'showLogin'])->name('login');
//Route::post('login', [CustomLoginController::class, 'login'])->name('login.submit');
//Route::get('logout', [CustomLoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');



Route::get('/print/{type}/{id}', [SaleController::class, 'print'])->name('print.document');
Route::get('sale/create', [SaleController::class, 'create'])->name('sales.create');
Route::post('sale/store', [SaleController::class, 'store'])->name('sales.store');
Route::get('/sale/print/{id}', [SaleController::class, 'printPanel'])->name('sale.print.panel');
Route::get('/sale/edit/{id}', [SaleController::class, 'edit'])->name('sales.edit');
Route::post('/sale/update/{id}', [SaleController::class, 'update'])->name('sales.update');


// CUSTOMER BALANCE PAGE
Route::get('/customer-balance', [CustomerBalanceController::class, 'index'])
    ->name('customer.balance');

// AJAX – LEDGER FOR ONE CUSTOMER
Route::get('/customer-ledger/{customer}', [CustomerBalanceController::class, 'ledger'])
    ->name('customer.ledger');



// PAGE OPEN
Route::get(
    '/customer-ledger-report',
    [CustomerLedgerReportController::class, 'index']
)->name('customer.ledger.report');

// AJAX FETCH
Route::get(
    '/fetch-customer-ledger',
    [CustomerLedgerReportController::class, 'fetchCustomerLedger']
)->name('fetch-Customer-ledger');



// DELETE FULL SALE (sale_records + items + gate_pass + invoices)
// hard delete sale + related records
Route::delete('sale/delete/{id}', [SaleController::class, 'destroy'])->name('sale.delete');


Route::delete('/customer-payment/delete/{id}', [CustomerBalanceController::class, 'deletePayment'])
    ->name('customer.payment.delete');
Route::get('/', function () {
    return redirect('/dashboard');
});
Route::get('/', function () {
    return view('auth.welcome');
});