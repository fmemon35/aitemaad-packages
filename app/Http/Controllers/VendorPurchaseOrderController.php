<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\Product;
use App\Models\VendorPurchaseOrder;
use App\Models\VendorPurchaseOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorPurchaseOrderController extends Controller
{
    /* =====================================================
       1. LIST
    ===================================================== */
    public function index()
    {
        $purchaseOrders = VendorPurchaseOrder::with('vendor')
    ->orderByDesc('id')
    ->paginate(20);   // ✅ MUST

        return view('vendor_purchase_orders.index', compact('purchaseOrders'));
    }

    /* =====================================================
       2. CREATE
    ===================================================== */
    public function create()
    {
        $vendors  = Vendor::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('vendor_purchase_orders.create', compact(
            'vendors',
            'products'
        ));
    }

    /* =====================================================
       3. STORE
    ===================================================== */
    public function store(Request $request)
    {
        $request->validate([
            'vendor_id'              => 'required|exists:vendors,id',
            'sale_type'              => 'required|in:tax,non-tax',
            'po_date'                => 'required|date',
            'delivery_date'          => 'nullable|date',
            'payment_terms'          => 'nullable|string|max:100',
            'remarks'                => 'nullable|string',

            'items'                  => 'required|array|min:1',
            'items.*.product_id'     => 'required|exists:products,id',
            'items.*.quantity'       => 'required|numeric|min:0.01',
            'items.*.rate'           => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {

            /* ================= CALCULATIONS ================= */
            $subtotal = 0;

            foreach ($request->items as $item) {
                $subtotal += ((float)$item['quantity'] * (float)$item['rate']);
            }

            $taxRate   = $request->sale_type === 'tax'
                        ? (float) ($request->tax_rate ?? 0)
                        : 0;

            $taxAmount  = ($subtotal * $taxRate) / 100;
            $grandTotal = $subtotal + $taxAmount;

            /* ================= CREATE PO ================= */
            $po = VendorPurchaseOrder::create([
                'po_number'      => $this->generatePoNumber(),
                'vendor_id'      => $request->vendor_id,
                'sale_type'      => $request->sale_type,
                'po_date'        => $request->po_date,
                'delivery_date'  => $request->delivery_date,
                'payment_terms'  => $request->payment_terms,
                'remarks'        => $request->remarks,

                // 🔴 REQUIRED BY DB
                'subtotal'       => $subtotal,
                'tax_rate'       => $taxRate ?: null,
                'tax_amount'     => $taxAmount ?: null,
                'grand_total'    => $grandTotal,
            ]);

            /* ================= ITEMS ================= */
            foreach ($request->items as $item) {

                $qty    = (float) $item['quantity'];
                $rate   = (float) $item['rate'];
                $amount = $qty * $rate;

                VendorPurchaseOrderItem::create([
                    'purchase_order_id' => $po->id,
                    'product_id'        => $item['product_id'],
                    'quantity'          => $qty,
                    'rate'              => $rate,
                    'amount'            => $amount,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('vendor.po.index')
                ->with('success', 'Purchase Order created successfully.');

        } catch (\Throwable $e) {

            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }

    /* =====================================================
       4. SHOW / PRINT
    ===================================================== */
    public function print($id)
{
    $po = VendorPurchaseOrder::with([
        'vendor',
        'items.product'
    ])->findOrFail($id);

    return view('vendor_purchase_orders.print', compact('po'));
}

    /* =====================================================
       5. DELETE
    ===================================================== */
    public function destroy($id)
    {
        VendorPurchaseOrder::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Purchase Order deleted successfully.'
        ]);
    }

    /* =====================================================
       PO NUMBER GENERATOR (PO-0001)
    ===================================================== */
    private function generatePoNumber()
    {
        $last = VendorPurchaseOrder::orderByDesc('id')->first();

        if (!$last) {
            return 'PO-0001';
        }

        $num = (int) str_replace('PO-', '', $last->po_number);
        return 'PO-' . str_pad($num + 1, 4, '0', STR_PAD_LEFT);
    }
    public function edit($id)
{
    $po = VendorPurchaseOrder::with('items')->findOrFail($id);

    $vendors = Vendor::all();
    $products = Product::all();

    return view(
        'vendor_purchase_orders.edit',
        compact('po','vendors','products')
    );
}
public function update(Request $request)
{
    $request->validate([
        'po_id'                  => 'required|exists:vendor_purchase_orders,id',
        'vendor_id'              => 'required|exists:vendors,id',
        'sale_type'              => 'required|in:tax,non-tax',
        'po_date'                => 'required|date',
        'delivery_date'          => 'nullable|date',
        'payment_terms'          => 'nullable|string|max:100',
        'remarks'                => 'nullable|string',

        'items'                  => 'required|array|min:1',
        'items.*.product_id'     => 'required|exists:products,id',
        'items.*.quantity'       => 'required|numeric|min:0.01',
        'items.*.rate'           => 'required|numeric|min:0',
    ]);

    DB::beginTransaction();

    try {

        $po = VendorPurchaseOrder::findOrFail($request->po_id);

        /* ===== CALCULATIONS ===== */
        $subtotal = 0;

        foreach ($request->items as $item) {
            $subtotal += ((float)$item['quantity'] * (float)$item['rate']);
        }

        $taxRate = $request->sale_type === 'tax'
            ? (float)($request->tax_rate ?? 0)
            : 0;

        $taxAmount  = ($subtotal * $taxRate) / 100;
        $grandTotal = $subtotal + $taxAmount;

        /* ===== UPDATE PO ===== */
        $po->update([
            'vendor_id'      => $request->vendor_id,
            'sale_type'      => $request->sale_type,
            'po_date'        => $request->po_date,
            'delivery_date'  => $request->delivery_date,
            'payment_terms'  => $request->payment_terms,
            'remarks'        => $request->remarks,
            'subtotal'       => $subtotal,
            'tax_rate'       => $taxRate ?: null,
            'tax_amount'     => $taxAmount ?: null,
            'grand_total'    => $grandTotal,
        ]);

        /* ===== REMOVE OLD ITEMS ===== */
        VendorPurchaseOrderItem::where(
            'purchase_order_id',
            $po->id
        )->delete();

        /* ===== INSERT NEW ITEMS ===== */
        foreach ($request->items as $item) {

            $qty    = (float)$item['quantity'];
            $rate   = (float)$item['rate'];

            VendorPurchaseOrderItem::create([
                'purchase_order_id' => $po->id,
                'product_id'        => $item['product_id'],
                'quantity'          => $qty,
                'rate'              => $rate,
                'amount'            => $qty * $rate,
            ]);
        }

        DB::commit();

        return redirect()
        ->route('vendor.po.index')
        ->with('success','Purchase Order updated successfully.');

    } catch (\Throwable $e) {

        DB::rollBack();
        return back()->with('error',$e->getMessage());
    }
}
}