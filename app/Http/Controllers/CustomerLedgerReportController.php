<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\SaleRecord;
use App\Models\CustomerPayment;
use App\Models\GatePass;
use App\Models\CompanyInvoice;
use App\Models\SalesTaxInvoice;

class CustomerLedgerReportController extends Controller
{
    // PAGE LOAD
    public function index()
    {
        $Customers = Customer::orderByRaw('LOWER(name) ASC')->get();
        return view('admin_panel.report.customer_ledger_report', compact('Customers'));
    }

    // AJAX LEDGER
    public function fetchCustomerLedger(Request $request)
    {
        $customerId = $request->Customer_id;
        $startDate  = $request->start_date;
        $endDate    = $request->end_date;

        $customer = Customer::findOrFail($customerId);

        /* =========================
           OPENING BALANCE
        ========================= */
        $opening = (float) ($customer->opening_balance ?? 0);

        $prevSales = SaleRecord::where('customer_id', $customerId)
            ->where('date', '<', $startDate)
            ->get()
            ->sum(function ($sale) {
                return $sale->sale_type === 'tax'
                    ? ($sale->grand_total ?? ($sale->total_amount + $sale->tax_amount))
                    : $sale->total_amount;
            });

        $prevPayments = CustomerPayment::where('customer_id', $customerId)
            ->where('payment_date', '<', $startDate)
            ->sum('amount_paid');

        $openingBalance = $opening + $prevSales - $prevPayments;

        /* =========================
           SALES + PAYMENTS IN RANGE
        ========================= */
        $ledger = [];

        // SALES
        $sales = SaleRecord::where('customer_id', $customerId)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        foreach ($sales as $sale) {

            $amount = $sale->sale_type === 'tax'
                ? ($sale->grand_total ?? ($sale->total_amount + $sale->tax_amount))
                : $sale->total_amount;

            $gatePass = GatePass::where('gp_number', $sale->gp_number)->first();

            $invoiceNo = null;

            if ($gatePass) {
                $ci = CompanyInvoice::where('gate_pass_id', $gatePass->id)->first();
                

                if ($ci){
			 $invoiceNo = $ci->ci_number;
                	}
            }

            $ledger[] = [
                'date'        => $sale->date,
                'type'        => 'Sale',
                'invoice_no'  => $invoiceNo ?? '-',
                'debit'       => (float) $amount,
                'credit'      => 0,
            ];
        }

        // PAYMENTS
        $payments = CustomerPayment::where('customer_id', $customerId)
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->get();

        foreach ($payments as $payment) {
            $ledger[] = [
                'date'        => $payment->payment_date,
                'type'        => 'Payment',
                'invoice_no'  => $payment->detail ?? '-',
                'debit'       => 0,
                'credit'      => (float) $payment->amount_paid,
            ];
        }

        /* =========================
           SORT + TOTALS
        ========================= */
        usort($ledger, fn($a, $b) => strtotime($a['date']) <=> strtotime($b['date']));

        $totalDebit  = collect($ledger)->sum('debit');
        $totalCredit = collect($ledger)->sum('credit');

        return response()->json([
            'ledger_data'     => $ledger,
            'opening_balance' => $openingBalance,
            'closing_balance' => $openingBalance + $totalDebit - $totalCredit,
            'total_debit'     => $totalDebit,
            'total_credit'    => $totalCredit,
            'startDate'       => $startDate,
            'endDate'         => $endDate,
        ]);
    }
}