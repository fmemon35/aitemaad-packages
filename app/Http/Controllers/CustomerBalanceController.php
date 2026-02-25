<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\SaleRecord;
use App\Models\CustomerPayment;
use App\Models\GatePass;
use App\Models\CompanyInvoice;
use App\Models\SalesTaxInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CustomerBalanceController extends Controller
{
    /**
     * LEFT SIDE: Customers list + balance
     * Balance = opening_balance + all sales - all payments
     * Sales from sale_records, Payments from customer_payments
     */
    public function index()
    {
        $customers = Customer::orderByRaw('LOWER(name) ASC')->get();

        foreach ($customers as $c) {
            $opening = (float)($c->opening_balance ?? 0);

            // Total Sales (sale_records)
            $sales = SaleRecord::where('customer_id', $c->id)->get();

            $totalSales = 0;
            foreach ($sales as $sale) {
                // Non-tax: total_amount
                // Tax: grand_total (fallback total_amount + tax_amount)
                if ($sale->sale_type === 'tax') {
                    $amount = $sale->grand_total
                             ?? ($sale->total_amount + $sale->tax_amount);
                } else {
                    $amount = $sale->total_amount;
                }
                $totalSales += (float)$amount;
            }

            // Total Payments (customer_payments)
            $totalPayments = CustomerPayment::where('customer_id', $c->id)->sum('amount_paid');

            $closingBalance = $opening + $totalSales - $totalPayments;

            // extra attribute for view
            $c->closing_balance = $closingBalance;
        }

        return view('customers.customer_balance', compact('customers'));
    }

    /**
     * RIGHT SIDE: Ledger detail (AJAX)
     * Combine Sales + Payments in single list
     */
public function ledger($customerId)
{
    $customer = Customer::findOrFail($customerId);

    $entries = [];

    // SALES
    $sales = SaleRecord::where('customer_id', $customer->id)
        ->orderBy('date')
        ->get();

    foreach ($sales as $sale) {

       if ($sale->sale_type === 'tax') {
    $amount = $sale->grand_total
            ?? ($sale->subtotal_amount + ($sale->tax_amount ?? 0));
} else {
    // NON-TAX SALE (FIX)
    $amount = $sale->grand_total
            ?? $sale->subtotal_amount
            ?? 0;
}

        $gatePass = GatePass::where('gp_number', $sale->gp_number)->first();

        $companyInvoice = $gatePass
            ? CompanyInvoice::where('gate_pass_id', $gatePass->id)->first()
            : null;

        $salesTaxInvoice = $gatePass
            ? SalesTaxInvoice::where('gate_pass_id', $gatePass->id)->first()
            : null;

        $remarks = [];

        if ($sale->sale_type === 'tax' && $salesTaxInvoice) {
            $remarks[] = 'ST: ' . $salesTaxInvoice->st_number;
        }

        if ($companyInvoice) {
            $remarks[] = 'CI: ' . $companyInvoice->ci_number;
        }

        $entries[] = [
            'row_type' => 'sale',
            'id' => $sale->id,
            'date' => Carbon::parse($sale->date)->format('d-m-Y'),
            
            'type' => 'Sale',
            'amount' => (float)$amount,
            'remarks' => count($remarks) ? implode(' | ', $remarks) : '-',
            'print_url' => $gatePass ? route('sale.print.panel', $gatePass->id) : null,
            'delete_url' => route('sale.delete', $sale->id),
        ];
    }

    // PAYMENTS
    $payments = CustomerPayment::where('customer_id', $customer->id)
        ->orderBy('payment_date')
        ->get();

    foreach ($payments as $payment) {
        $entries[] = [
            'row_type' => 'payment',
            'id' => $payment->id,
            'date' => Carbon::parse($payment->payment_date)->format('d-m-Y'),
            
            'type' => 'Payment',
            'amount' => (float)$payment->amount_paid,
            'remarks' => $payment->detail ?? '-',
            'delete_url' => route('customer.payment.delete', $payment->id),
        ];
    }

    // SAFE SORT (NEWEST FIRST)
    usort($entries, function ($a, $b) {
        $dateA = strtotime($a['date'] ?? '1970-01-01');
        $dateB = strtotime($b['date'] ?? '1970-01-01');
        return $dateB <=> $dateA; 
    });

    return response()->json($entries);
}
public function edit($id)
{
    $sale = SaleRecord::with(['items', 'customer'])->findOrFail($id);

    $gatePass = GatePass::where('gp_number', $sale->gp_number)->first();
    $companyInvoice = CompanyInvoice::where('gate_pass_id', $gatePass->id ?? 0)->first();
    $salesTaxInvoice = SalesTaxInvoice::where('gate_pass_id', $gatePass->id ?? 0)->first();

    $customers = Customer::all();
    $products = Product::all();

    return view('sales.edit_sale', compact('sale', 'gatePass', 'companyInvoice', 'salesTaxInvoice', 'customers', 'products'));
}

public function calculateCustomerBalance($customerId)
{
    $customer = Customer::findOrFail($customerId);

    $opening = (float) ($customer->opening_balance ?? 0);

    $sales = SaleRecord::where('customer_id', $customerId)->get();

    $totalSales = 0;
    foreach ($sales as $sale) {
        if ($sale->sale_type === 'tax') {
            $amount = $sale->grand_total
                ?? ($sale->total_amount + $sale->tax_amount);
        } else {
            $amount = $sale->total_amount;
        }
        $totalSales += (float)$amount;
    }

    $totalPayments = CustomerPayment::where('customer_id', $customerId)
        ->sum('amount_paid');

    return $opening + $totalSales - $totalPayments;
}

}
