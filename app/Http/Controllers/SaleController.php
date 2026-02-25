<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Products;
use App\Models\GatePass;
use App\Models\GatePassItem;
use App\Models\SalesTaxInvoice;
use App\Models\CompanyInvoice;
use App\Models\Serial;
use App\Models\Ledger;
use App\Models\SaleRecord;
use App\Models\SaleRecordItem;
use App\Models\Quotation;
use App\Models\QuotationItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SaleController extends Controller
{
    public function create(Request $request)
{
    $customers = Customer::orderBy('name')->get();
    $products  = Products::orderBy('name')->get();

    $quotation = null;

    // 🔹 ONLY if converting from quotation
    if ($request->filled('quotation_id')) {

        $quotation = Quotation::with('items')->findOrFail($request->quotation_id);

        // 🔒 Safety: already converted
        if ($quotation->is_converted) {
            return redirect()
                ->route('quotations.print.panel', $quotation->id)
                ->with('error', 'This quotation has already been converted to a sale.');
        }
    }

    // 🔹 IMPORTANT: correct view name
    return view('sales.create_sale', compact(
        'customers',
        'products',
        'quotation'
    ));
}
    public function store(Request $r)
{
    // ================= VALIDATION =================
    $r->validate([
        'sale_type'              => 'required|in:tax,non-tax',
        'date'                   => 'required|date',
        'delivery_time'          => 'nullable',
        'customer_id'            => 'required|exists:customers,id',
        'builty_no'              => 'nullable|string',
        'purchase_order_no'      => 'nullable|string',
        'bill_due_date'          => 'nullable|date',
        'tax_rate'               => 'nullable|numeric|min:0',
        'quotation_id'           => 'nullable|exists:quotations,id',
        'items'                  => 'required|array|min:1',
        'items.*.product_id'     => 'required|exists:products,id',
        'items.*.quantity_pcs'   => 'required|integer|min:1',
        'items.*.rate'           => 'required|numeric|min:0',
    ]);

    DB::beginTransaction();

    try {

        /* =====================================================
           1. GATE PASS
        ===================================================== */
        $gatePass = GatePass::create([
            'gp_number'         => $r->sale_type === 'tax'
                                   ? Serial::nextNumber('gp_tax', 'GP-')
                                   : Serial::nextSimple('gp_nontax'),
            'type'              => $r->sale_type,
            'date'              => $r->date,
            'delivery_time'     => $r->delivery_time,
            'customer_id'       => $r->customer_id,
            'company_name'      => env('COMPANY_NAME', 'AITEMAAD PACKAGES'),
            'builty_no'         => $r->builty_no,
            'purchase_order_no' => $r->purchase_order_no,
        ]);

        /* =====================================================
           2. SALE RECORD (MASTER)
        ===================================================== */
        $saleRecord = SaleRecord::create([
            'gp_number'         => $gatePass->gp_number,
            'sale_type'         => $r->sale_type,
            'date'              => $r->date,
            'delivery_time'     => $r->delivery_time,
            'customer_id'       => $r->customer_id,
            'company_name'      => $gatePass->company_name,
            'builty_no'         => $gatePass->builty_no,
            'purchase_order_no' => $gatePass->purchase_order_no,
            'bill_due_date'     => $r->bill_due_date,

            'total_pcs'         => 0,
            'subtotal_amount'   => 0,
            'tax_rate'          => null,
            'tax_amount'        => null,
            'grand_total'       => 0,
        ]);

        /* =====================================================
           3. ITEMS LOOP (PCS ONLY)
        ===================================================== */
        $totalPcs = 0;
        $subTotal = 0;

        foreach ($r->items as $item) {

            $qty    = (int) $item['quantity_pcs'];
            $rate   = (float) $item['rate'];
            $amount = $qty * $rate;

            // Gate Pass Item
            GatePassItem::create([
                'gate_pass_id' => $gatePass->id,
                'product_id'   => $item['product_id'],
                'quantity_pcs' => $qty,
                'rate'         => $rate,
                'amount'       => $amount,
            ]);

            // Sale Record Item
            SaleRecordItem::create([
                'sale_record_id' => $saleRecord->id,
                'product_id'     => $item['product_id'],
                'quantity_pcs'   => $qty,
                'rate'           => $rate,
                'amount'         => $amount,
            ]);

            $totalPcs += $qty;
            $subTotal += $amount;
        }

        /* =====================================================
           4. TAX CALCULATION
        ===================================================== */
        $taxRate   = ($r->sale_type === 'tax') ? ($r->tax_rate ?? 0) : 0;
        $taxAmount = ($subTotal * $taxRate) / 100;
        $grandTotal= $subTotal + $taxAmount;

        /* =====================================================
           5. UPDATE SALE RECORD TOTALS
        ===================================================== */
        $saleRecord->update([
            'total_pcs'       => $totalPcs,
            'subtotal_amount' => $subTotal,
            'tax_rate'        => $taxRate ?: null,
            'tax_amount'      => $taxAmount ?: null,
            'grand_total'     => $grandTotal,
        ]);

        /* =====================================================
           6. COMPANY INVOICE (TAX + NON-TAX MERGED)
        ===================================================== */
        $invoice = CompanyInvoice::create([
            'ci_number'        => $r->sale_type === 'tax'
                                  ? Serial::nextNumber('ci_tax', 'CI-')
                                  : Serial::nextSimple('ci_nontax'),
            'type'             => $r->sale_type,
            'gate_pass_id'     => $gatePass->id,
            'date'             => $r->date,
            'company_name'     => $saleRecord->company_name,
            'purchase_order_no'=> $saleRecord->purchase_order_no,
            'builty_no'        => $saleRecord->builty_no,
            'bill_due_date'    => $saleRecord->bill_due_date,
            'subtotal_amount'  => $subTotal,
            'tax_rate'         => $taxRate ?: null,
            'tax_amount'       => $taxAmount ?: null,
            'grand_total'      => $grandTotal,
        ]);

        // link invoice number with sale record
        $saleRecord->update([
            'ci_number' => $invoice->ci_number
        ]);

        /* =====================================================
           7. CUSTOMER BALANCE + LEDGER
        ===================================================== */
        $customer = Customer::findOrFail($r->customer_id);
        $oldBal   = $customer->balance ?? 0;
        $newBal   = $oldBal + $grandTotal;

        $customer->update(['balance' => $newBal]);

        Ledger::create([
            'customer_id'    => $customer->id,
            'entry_date'     => $r->date,
            'entry_type'     => 'sale',
            'reference_type' => 'company_invoice',
            'reference_id'   => $invoice->id,
            'debit'          => $grandTotal,
            'credit'         => 0,
            'balance_after'  => $newBal,
        ]);

/* =====================================================
   8. MARK QUOTATION AS CONVERTED (FINAL FIX)
===================================================== */
if (!empty($r->quotation_id)) {

    $quotation = Quotation::find($r->quotation_id);

    if ($quotation && (int)$quotation->is_converted === 0) {

        $quotation->is_converted = 1;
        $quotation->converted_at = now();
        $quotation->sale_id = $saleRecord->id;
        

        $quotation->save();
    }
}

        DB::commit();

        return redirect()
            ->route('sale.print.panel', $gatePass->id)
            ->with('success', 'Sale saved successfully.');

    } catch (\Throwable $e) {
        DB::rollBack();
        return back()->with('error', $e->getMessage());
    }
}

    public function printPanel($id)
    {
        $gp = GatePass::with(['customer', 'items', 'companyInvoice'])
                      ->findOrFail($id);

        return view('sales.print_panel', compact('gp'));
    }

   public function print($type, $id)
{
    switch ($type) {

        case 'gp_tax':
            $gp = GatePass::with(['customer','items.product'])
                          ->findOrFail($id);
            return view('prints.gatepass_tax', compact('gp'));

        case 'gp_nontax':
            $gp = GatePass::with(['customer','items.product'])
                          ->findOrFail($id);
            return view('prints.gatepass_nontax', compact('gp'));

        case 'ci_tax':
            $ci = CompanyInvoice::with([
                    'gatePass.customer',
                    'gatePass.items.product',
                ])->findOrFail($id);

            return view('prints.company_invoice_tax', compact('ci'));

        case 'ci_nontax':
            $ci = CompanyInvoice::with([
                    'gatePass.customer',
                    'gatePass.items.product',
                ])->findOrFail($id);

            return view('prints.company_invoice_nontax', compact('ci'));

        default:
            abort(404);
    }
}
  
// inside SaleController (add these methods)


public function edit($id)
{
    $sale = SaleRecord::with([
        'items.product',
        'customer',
        'gatePass.companyInvoice'
    ])->findOrFail($id);

    $gatePass       = $sale->gatePass;
    $companyInvoice = $gatePass?->companyInvoice;

    $customers = Customer::orderByRaw('LOWER(name) ASC')->get();
    $products  = Products::orderBy('name')->get(); // ✅ Products model

    return view('sale.edit_sale', compact(
        'sale',
        'gatePass',
        'companyInvoice',
        'customers',
        'products'
    ));
}

public function update(Request $r, $id)
{
    // ================= VALIDATION =================
    $r->validate([
        'items'                  => 'required|array|min:1',
        'items.*.product_id'     => 'required|exists:products,id',
        'items.*.quantity_pcs'   => 'required|integer|min:1',
        'items.*.rate'           => 'required|numeric|min:0',
        'tax_rate'               => 'nullable|numeric|min:0',
        'builty_no'              => 'nullable|string',
        'purchase_order'         => 'nullable|string',
        'delivery_time'          => 'nullable',
        'bill_due_date'          => 'nullable|date',
    ]);

    DB::beginTransaction();

    try {

        // ================= LOAD MASTER =================
        $saleRecord = SaleRecord::findOrFail($id);
        $gatePass   = GatePass::where('gp_number', $saleRecord->gp_number)->firstOrFail();
        $invoice    = CompanyInvoice::where('gate_pass_id', $gatePass->id)->firstOrFail();

        // old total for balance reverse
        $oldGrandTotal = (float) $saleRecord->grand_total;

        // ================= CLEAR OLD ITEMS =================
        GatePassItem::where('gate_pass_id', $gatePass->id)->delete();
        SaleRecordItem::where('sale_record_id', $saleRecord->id)->delete();

        // ================= RE-CALCULATE =================
        $totalPcs   = 0;
        $subTotal   = 0;

        foreach ($r->items as $item) {

            $qty    = (int) $item['quantity_pcs'];
            $rate   = (float) $item['rate'];
            $amount = $qty * $rate;

            // Gate Pass Item
            GatePassItem::create([
                'gate_pass_id' => $gatePass->id,
                'product_id'   => $item['product_id'],
                'quantity_pcs' => $qty,
                'rate'         => $rate,
                'amount'       => $amount,
            ]);

            // Sale Record Item
            SaleRecordItem::create([
                'sale_record_id' => $saleRecord->id,
                'product_id'     => $item['product_id'],
                'quantity_pcs'   => $qty,
                'rate'           => $rate,
                'amount'         => $amount,
            ]);

            $totalPcs += $qty;
            $subTotal += $amount;
        }

        // ================= TAX =================
        $taxRate   = ($saleRecord->sale_type === 'tax')
                        ? (float) ($r->tax_rate ?? $saleRecord->tax_rate ?? 0)
                        : 0;

        $taxAmount = ($subTotal * $taxRate) / 100;
        $grandTotal = $subTotal + $taxAmount;

        // ================= UPDATE SALE RECORD =================
        $saleRecord->update([
            'delivery_time'   => $r->delivery_time,
            'builty_no'       => $r->builty_no,
            'purchase_order_no'=> $r->purchase_order,
            'bill_due_date'   => $r->bill_due_date,
            'total_pcs'       => $totalPcs,
            'subtotal_amount' => $subTotal,
            'tax_rate'        => $taxRate ?: null,
            'tax_amount'      => $taxAmount ?: null,
            'grand_total'     => $grandTotal,
        ]);

        // ================= UPDATE GATE PASS =================
        $gatePass->update([
            'delivery_time'    => $r->delivery_time,
            'builty_no'        => $r->builty_no,
            'purchase_order_no'=> $r->purchase_order,
        ]);

        // ================= UPDATE COMPANY INVOICE =================
        $invoice->update([
            'date'              => $saleRecord->date,
            'purchase_order_no' => $r->purchase_order,
            'builty_no'         => $r->builty_no,
            'bill_due_date'     => $r->bill_due_date,
            'subtotal_amount'  => $subTotal,
            'tax_rate'         => $taxRate ?: null,
            'tax_amount'       => $taxAmount ?: null,
            'grand_total'      => $grandTotal,
        ]);

        // ================= CUSTOMER BALANCE =================
        $customer = Customer::findOrFail($saleRecord->customer_id);
        $customer->balance = ($customer->balance ?? 0) - $oldGrandTotal + $grandTotal;
        $customer->save();

        // ================= LEDGER =================
        Ledger::where('reference_type', 'company_invoice')
              ->where('reference_id', $invoice->id)
              ->delete();

        Ledger::create([
            'customer_id'    => $customer->id,
            'entry_date'     => $saleRecord->date,
            'entry_type'     => 'sale',
            'reference_type' => 'company_invoice',
            'reference_id'   => $invoice->id,
            'debit'          => $grandTotal,
            'credit'         => 0,
            'balance_after'  => $customer->balance,
        ]);

        DB::commit();

        return redirect()
            ->route('sales.edit', $saleRecord->id)
            ->with('success', 'Sale updated successfully.');

    } catch (\Throwable $e) {
        DB::rollBack();
        return back()->with('error', $e->getMessage());
    }
}
public function destroy($id)
{
    DB::beginTransaction();

    try {

        // ================= LOAD MASTER =================
        $sale = SaleRecord::findOrFail($id);
        $gatePass = GatePass::where('gp_number', $sale->gp_number)->first();
        $invoice  = $gatePass
                        ? CompanyInvoice::where('gate_pass_id', $gatePass->id)->first()
                        : null;

        // ================= CUSTOMER BALANCE REVERSE =================
        $customer = Customer::find($sale->customer_id);
        if ($customer) {
            $customer->balance = ($customer->balance ?? 0) - (float) $sale->grand_total;
            $customer->save();
        }

        // ================= LEDGER DELETE =================
        if ($invoice) {
            Ledger::where('reference_type', 'company_invoice')
                  ->where('reference_id', $invoice->id)
                  ->delete();
        }

        // ================= DELETE ITEMS =================
        SaleRecordItem::where('sale_record_id', $sale->id)->delete();

        if ($gatePass) {
            GatePassItem::where('gate_pass_id', $gatePass->id)->delete();
        }

        // ================= DELETE INVOICE =================
        if ($invoice) {
            $invoice->delete();
        }

        // ================= DELETE GATE PASS =================
        if ($gatePass) {
            $gatePass->delete();
        }

        // ================= DELETE SALE =================
        $sale->delete();

        DB::commit();

        return response()->json([
            'status'  => 'success',
            'message' => 'Sale deleted successfully.'
        ]);

    } catch (\Throwable $e) {

        DB::rollBack();

        \Log::error('Sale delete error', [
            'sale_id' => $id,
            'error'   => $e->getMessage()
        ]);

        return response()->json([
            'status'  => 'error',
            'message' => 'Delete failed: ' . $e->getMessage()
        ], 500);
    }
}
}
