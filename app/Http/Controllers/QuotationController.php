<?php

namespace App\Http\Controllers;

use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuotationController extends Controller
{
    public function create()
    {
        return view('quotations.create', [
            'customers' => Customer::orderBy('name')->get(),
            'products'  => Product::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        // ✅ VALIDATION (quotation_date MUST be here)
        $validated = $request->validate([
            'sale_type'       => 'required|in:tax,non-tax',
            'quotation_date'  => 'required|date',
            'customer_id'     => 'required|exists:customers,id',
            'tax_rate'        => 'nullable|numeric|min:0',
            'items'           => 'required|array|min:1',
            'items.*.product_id'   => 'required|exists:products,id',
            'items.*.quantity_pcs' => 'required|numeric|min:1',
            'items.*.rate'         => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {

            // 🔢 AUTO QUOTATION NUMBER
            $lastId = Quotation::max('id') ?? 0;
            $quotationNo = 'QT-' . str_pad($lastId + 1, 5, '0', STR_PAD_LEFT);

            // 🔢 CALCULATIONS
            $subtotal  = 0;
            foreach ($validated['items'] as $item) {
                $subtotal += $item['quantity_pcs'] * $item['rate'];
            }

            $taxRate   = ($validated['sale_type'] === 'tax')
                ? ($validated['tax_rate'] ?? 0)
                : 0;

            $taxAmount = ($subtotal * $taxRate) / 100;
            $grandTotal = $subtotal + $taxAmount;

            // ✅ MAIN QUOTATION (quotation_date is SAVED)
            $quotation = Quotation::create([
                'quotation_number' => $quotationNo,
                'sale_type'        => $validated['sale_type'],
                'customer_id'      => $validated['customer_id'],
                'quotation_date'   => $validated['quotation_date'],
                'tax_rate'         => $taxRate,
                'subtotal_amount'  => $subtotal,
                'tax_amount'       => $taxAmount,
                'grand_total'      => $grandTotal,
            ]);

            // ✅ ITEMS
            foreach ($validated['items'] as $item) {
                QuotationItem::create([
                    'quotation_id' => $quotation->id,
                    'product_id'   => $item['product_id'],
                    'quantity_pcs' => $item['quantity_pcs'],
                    'rate'         => $item['rate'],
                    'amount'       => $item['quantity_pcs'] * $item['rate'],
                ]);
            }

            DB::commit();

       return redirect()
            ->route('quotations.print.panel', $quotation->id)
            ->with('success', 'Quotation saved successfully');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }


    /* =========================
       PRINT QUOTATION
    ========================= */
    public function print($id)
    {
        $quotation = Quotation::with([
            'customer',
            'items.product'
        ])->findOrFail($id);

        return view('quotations.print', compact('quotation'));
    }

    /* =========================
       LIST (OPTIONAL)
    ========================= */
       public function index()
{
    $quotations = Quotation::with('customer')
        ->orderBy('quotation_date', 'desc')
        ->get();

    return view('quotations.index', compact('quotations'));
}

    /* =========================
       DELETE
    ========================= */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $quotation = Quotation::findOrFail($id);

            QuotationItem::where('quotation_id', $quotation->id)->delete();
            $quotation->delete();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message'=> 'Quotation deleted successfully'
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message'=> $e->getMessage()
            ], 500);
        }
    }
    public function printPanel($id)
    {
    $quotation = Quotation::with(['items.product','customer'])
        ->findOrFail($id);

    return view('quotations.print_panel', compact('quotation'));
    }


    public function convertToSale($id)
    {
    DB::beginTransaction();

    try {

        $quotation = Quotation::with('items')->findOrFail($id);

        // 🔒 OPTIONAL: prevent double conversion
        if ($quotation->is_converted ?? false) {
            return back()->with('error', 'Quotation already converted');
        }

        /* ===========================
           1️⃣ CREATE SALE RECORD
        ============================ */
        $sale = SaleRecord::create([
            'customer_id'    => $quotation->customer_id,
            'sale_type'      => $quotation->sale_type,
            'date'           => Carbon::now()->toDateString(),
            'tax_rate'       => $quotation->tax_rate,
            'total_amount'   => $quotation->subtotal_amount,
            'tax_amount'     => $quotation->tax_amount,
            'grand_total'    => $quotation->grand_total,
            'remarks'        => 'Converted from Quotation ' . $quotation->quotation_number,
        ]);

        /* ===========================
           2️⃣ CREATE GATE PASS
        ============================ */
        $gp = GatePass::create([
            'customer_id' => $quotation->customer_id,
            'gp_number'   => 'GP-' . str_pad(GatePass::max('id') + 1, 5, '0', STR_PAD_LEFT),
            'type'        => $quotation->sale_type,
            'date'        => now(),
        ]);

        /* ===========================
           3️⃣ GATE PASS ITEMS
        ============================ */
        foreach ($quotation->items as $item) {

            GatePassItem::create([
                'gate_pass_id' => $gp->id,
                'product_id'   => $item->product_id,
                'quantity_pcs' => $item->quantity_pcs,
                'rate'         => $item->rate,
                'amount'       => $item->amount,
            ]);
        }

        /* ===========================
           4️⃣ LINK SALE ↔ GP
        ============================ */
        $sale->update([
            'gp_number' => $gp->gp_number
        ]);

        /* ===========================
           5️⃣ MARK QUOTATION CONVERTED
        ============================ */
        $quotation->update([
            'is_converted' => 1
        ]);

        DB::commit();

        /* ===========================
           6️⃣ REDIRECT TO SALE PRINT PANEL
        ============================ */
        return redirect()
            ->route('sale.print.panel', $gp->id)
            ->with('success', 'Quotation converted to Sale successfully');

        } catch (\Exception $e) {

        DB::rollBack();

        return back()->with('error', $e->getMessage());
        }
    }
public function edit($id)
{
    $quotation = Quotation::with('items')->findOrFail($id);

    $customers = Customer::all();
    $products  = Product::all();

    return view(
        'quotations.edit',
        compact('quotation','customers','products')
    );
}
public function update(Request $request)
{
    $validated = $request->validate([
        'quotation_id'    => 'required|exists:quotations,id',
        'sale_type'       => 'required|in:tax,non-tax',
        'quotation_date'  => 'required|date',
        'customer_id'     => 'required|exists:customers,id',
        'tax_rate'        => 'nullable|numeric|min:0',

        'items'                 => 'required|array|min:1',
        'items.*.product_id'    => 'required|exists:products,id',
        'items.*.quantity_pcs'  => 'required|numeric|min:1',
        'items.*.rate'          => 'required|numeric|min:0',
    ]);

    DB::beginTransaction();

    try {

        $quotation = Quotation::findOrFail($validated['quotation_id']);

        /* ===== CALCULATIONS ===== */
        $subtotal = 0;

        foreach ($validated['items'] as $item) {
            $subtotal += $item['quantity_pcs'] * $item['rate'];
        }

        $taxRate = $validated['sale_type'] === 'tax'
            ? ($validated['tax_rate'] ?? 0)
            : 0;

        $taxAmount = ($subtotal * $taxRate) / 100;
        $grandTotal = $subtotal + $taxAmount;

        /* ===== UPDATE MAIN ===== */
        $quotation->update([
            'sale_type'       => $validated['sale_type'],
            'customer_id'     => $validated['customer_id'],
            'quotation_date'  => $validated['quotation_date'],
            'tax_rate'        => $taxRate,
            'subtotal_amount' => $subtotal,
            'tax_amount'      => $taxAmount,
            'grand_total'     => $grandTotal,
        ]);

        /* ===== DELETE OLD ITEMS ===== */
        QuotationItem::where(
            'quotation_id',
            $quotation->id
        )->delete();

        /* ===== INSERT NEW ITEMS ===== */
        foreach ($validated['items'] as $item) {

            QuotationItem::create([
                'quotation_id' => $quotation->id,
                'product_id'   => $item['product_id'],
                'quantity_pcs' => $item['quantity_pcs'],
                'rate'         => $item['rate'],
                'amount'       => $item['quantity_pcs'] * $item['rate'],
            ]);
        }

        DB::commit();

        return redirect()
            ->route('quotations.index')
            ->with('success','Quotation updated successfully');

    } catch (\Throwable $e) {

        DB::rollBack();
        return back()->with('error',$e->getMessage());
    }
}

}