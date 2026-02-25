<?php

namespace App\Http\Controllers;

use App\Models\SalesTaxInvoice;
use App\Models\CompanyInvoice;

class InvoiceController extends Controller
{
    public function printSalesTax($id)
    {
        $invoice = SalesTaxInvoice::with('gatePass.items.product')->findOrFail($id);
        return view('sales.print_sales_tax_invoice', compact('invoice'));
    }

    public function printCompany($id)
    {
        $invoice = CompanyInvoice::with('gatePass.items.product')->findOrFail($id);

        if ($invoice->type == 'tax') {
            return view('sales.print_company_invoice_tax', compact('invoice'));
        } else {
            return view('sales.print_bill_nontax', compact('invoice'));
        }
    }
}