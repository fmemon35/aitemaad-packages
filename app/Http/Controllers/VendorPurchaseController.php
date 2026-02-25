<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\VendorPurchase;
use App\Models\Products;
use Illuminate\Http\Request;
   use App\Models\VendorPurchaseItem;

use DB;

class VendorPurchaseController extends Controller
{
    public function index()
    {
       $purchases = VendorPurchase::with('vendor')
    ->orderByDesc('purchase_date')
    ->paginate(20); // ✅ REQUIRED
        return view('vendor_purchases.index', compact('purchases'));
    }

   

public function create()
{
    $vendors  = Vendor::orderBy('name')->get();
    $products = Products::orderBy('name')->get(); // ✅ ADD THIS

    return view('vendor_purchases.create', compact(
        'vendors',
        'products' // ✅ PASS THIS
    ));
}



public function store(Request $r)
{
    $r->validate([
        'vendor_id'     => 'required|exists:vendors,id',
        'purchase_date' => 'required|date',
        'subtotal'      => 'required|numeric',
        'grand_total'   => 'required|numeric',
        'items'         => 'required|array|min:1',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity'   => 'required|numeric|min:0.01',
        'items.*.rate'       => 'required|numeric|min:0',
    ]);

    DB::transaction(function () use ($r) {

        $purchase = VendorPurchase::create([
            'purchase_no' => $this->generatePurchaseNo(),
            'vendor_id'     => $r->vendor_id,
            'purchase_date' => $r->purchase_date,
            'subtotal'      => $r->subtotal,
            'tax_amount'    => $r->tax_amount ?? 0,
            'grand_total'   => $r->grand_total,
            'remarks'       => $r->remarks,
        ]);

        foreach ($r->items as $row) {
            VendorPurchaseItem::create([
                'vendor_purchase_id' => $purchase->id,
                'product_id'         => $row['product_id'],
                'quantity'           => $row['quantity'],
                'rate'               => $row['rate'],
                'amount'             => $row['quantity'] * $row['rate'],
            ]);
        }
    });

    return redirect()
        ->route('vendor.purchases.index')
        ->with('success', 'Purchase saved with items');
}

    public function destroy($id)
    {
        VendorPurchase::findOrFail($id)->delete();
        return response()->json(['message' => 'Purchase deleted']);
    }
private function generatePurchaseNo()
{
    $last = VendorPurchase::whereNotNull('purchase_no')
        ->where('purchase_no', 'LIKE', 'PUR-%')
        ->orderByDesc('id')
        ->first();

    if (!$last) {
        return 'PUR-0001';
    }

    $num = (int) substr($last->purchase_no, 4);

    return 'PUR-' . str_pad($num + 1, 4, '0', STR_PAD_LEFT);
}
public function show($id)
{
    $purchase = VendorPurchase::with([
        'vendor',
        'items.product'
    ])->findOrFail($id);

    return view('vendor_purchases.partials.view', compact('purchase'));
}
}