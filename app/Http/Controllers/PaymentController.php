<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerPayment;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\SaleRecord;
use App\Http\Controllers\CustomerBalanceController;
use App\Models\GatePass;
use App\Models\CompanyInvoice;
use App\Models\SalesTaxInvoice;



class PaymentController extends Controller
{
    // SHOW PAGE
    public function customer_payments()
    {
        $customers = Customer::all();
        return view('admin_panel.payments.customer_payments', compact('customers'));
    }

    // GET BALANCE ONLY (NO LEDGER, NO LAST SALES)

    // STORE PAYMENT
    public function storeCustomerPayment(Request $request)
    {
        CustomerPayment::create([
            'customer_id' => $request->customer_id,
            'admin_id' => auth()->id(),
            'amount_paid' => $request->amount,   // ⭐ FIXED
            'payment_date' => $request->date,
            'method' => $request->bank,
            'detail' => $request->detail,
        ]);

        return redirect()->back()->with('success', 'Payment saved!');
    }



public function dailyPayments(Request $request)
{
    // Date range
    $startDate = $request->start_date ?? Carbon::today()->format('Y-m-d');
    $endDate   = $request->end_date   ?? Carbon::today()->format('Y-m-d');

    // Payments query
    $payments = CustomerPayment::with('customer')
        ->whereBetween('payment_date', [$startDate, $endDate])
        ->orderBy('payment_date', 'desc')
        ->get();

    // Total amount
    $totalAmount = $payments->sum('amount_paid');

    return view('admin_panel.payments.daily_payments', compact(
        'payments',
        'totalAmount',
        'startDate',
        'endDate'
    ));
}


public function dailySales(Request $request)
{
    $sales = collect();     // empty collection
    $totalSales = 0;
    $totalPcs = 0;

    $startDate = $request->start_date;
    $endDate   = $request->end_date;

    if ($startDate && $endDate) {

        $sales = SaleRecord::with('customer')
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'asc')
            ->get();

        $totalSales = $sales->sum(function ($sale) {
            return $sale->sale_type === 'tax'
                ? $sale->grand_total
                : $sale->total_amount;

        });
        $totalPcs   = $sales->sum('total_pcs');
    }

    return view('admin_panel.report.daily_sales', compact(
        'sales',
        'totalSales',
        'totalPcs',
        'startDate',
        'endDate'
    ));
}


public function getCustomerBalance($customerId)
{
    $balanceController = new CustomerBalanceController();
    $balance = $balanceController->calculateCustomerBalance($customerId);

    return response()->json([
        'balance' => round($balance, 0)
    ]);
}


public function getLastSales($customerId)
{
    $sales = SaleRecord::where('customer_id', $customerId)
        ->orderBy('date', 'desc')
        ->take(10)
        ->get();

    $result = [];

    foreach ($sales as $sale) {

        // ✅ Amount logic
        if ($sale->sale_type === 'tax') {
            $amount = $sale->grand_total
                ?? ($sale->total_amount + $sale->tax_amount);
        } else {
            $amount = $sale->total_amount;
        }

        // 🔗 Invoice reference
        $gatePass = GatePass::where('gp_number', $sale->gp_number)->first();

        $ci = $gatePass
            ? CompanyInvoice::where('gate_pass_id', $gatePass->id)->first()
            : null;

     
        $reference = [];
        if ($ci) $reference[] = 'CI-' . $ci->ci_number;
       

        $result[] = [
            'id'        => $sale->id,
            'date'      => date('d-m-Y', strtotime($sale->date)),
            'amount'    => (float)$amount,
            'reference' => count($reference) ? implode(', ', $reference) : '-'
        ];
    }

    return response()->json($result);
}
public function deletePayment($id)
{
    $payment = CustomerPayment::findOrFail($id);
    $customer = Customer::findOrFail($payment->customer_id);

    // 🔁 Reverse balance
    $customer->balance += $payment->amount_paid;
    $customer->save();

    $payment->delete();

    return response()->json([
        'success' => true,
        'message' => 'Payment deleted and balance adjusted'
    ]);
}
}
