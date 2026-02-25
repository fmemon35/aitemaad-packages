<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::orderBy('name')->get();
        return view('vendors.index', compact('vendors'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'name' => 'required|string',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'opening_balance' => 'nullable|numeric',
            'sales_tax_no' => 'nullable|string',
            'ntn_no' => 'nullable|string',
        ]);

        Vendor::create($r->all());

        return back()->with('success', 'Vendor added successfully');
    }

    public function destroy($id)
    {
        Vendor::findOrFail($id)->delete();
        return response()->json(['message' => 'Vendor deleted']);
    }
    public function update(Request $r)
{
    $vendor = Vendor::findOrFail($r->vendor_id);

    $vendor->update([
        'name' => $r->name,
        'phone' => $r->phone,
        'address' => $r->address,
        'opening_balance' => $r->opening_balance,
        'ntn_no' => $r->ntn_no,
        'sales_tax_no' => $r->sales_tax_no,
    ]);

    return back()->with('success','Vendor updated successfully');
}
}