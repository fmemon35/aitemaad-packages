<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $adminId = Auth::id();

        return view('dashboard', [
            'totalCustomers' => DB::table('customers')->count(),
            'totalSales'     => DB::table('sale_records')->count(),
            'todaySales'     => DB::table('sale_records')
                                    ->whereDate('date', now())
                                    ->sum('grand_total'),

            'todayPayments'  => DB::table('customer_payments')
                                    ->whereDate('payment_date', now())
                                    ->sum('amount_paid'),
        ]);
    }
}