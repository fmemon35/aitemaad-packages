<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CustomLoginController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::get('login', [CustomLoginController::class, 'showLogin'])->name('login');
Route::post('login', [CustomLoginController::class, 'login'])->name('login.submit');
Route::get('logout', [CustomLoginController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| DASHBOARD (Protected)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('home')
    ->middleware('checklogin');


/*
|--------------------------------------------------------------------------
| SALE ROUTES
|--------------------------------------------------------------------------
*/
Route::get('sale/create', [SaleController::class, 'create'])->name('sales.create')->middleware('checklogin');
Route::post('sale/store', [SaleController::class, 'store'])->name('sales.store')->middleware('checklogin');
Route::get('/sale/print/{id}', [SaleController::class, 'printPanel'])->name('sale.print.panel')->middleware('checklogin');

Route::get('/print/{type}/{id}', [SaleController::class, 'print'])
    ->name('print.document')
    ->middleware('checklogin');


Route::get('/', function () {
    return redirect('/login');
});
