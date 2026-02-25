<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\VendorPayment;
use Illuminate\Http\Request;
use DB;

class VendorPaymentController extends Controller
{
    public function index()
    {
        $payments = VendorPayment::with('vendor')
            ->orderByDesc('payment_date')
            ->get();

        return view('vendor_payments.index', compact('payments'));
    }

    public function create()
    {
        $vendors = Vendor::orderBy('name')->get();
        return view('vendor_payments.create', compact('vendors'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'vendor_id'    => 'required|exists:vendors,id',
            'payment_date' => 'required|date',
            'amount'       => 'required|numeric|min:1',
            'payment_type' => 'required',
        ]);

        VendorPayment::create([
            'vendor_id'    => $r->vendor_id,
            'payment_date' => $r->payment_date,
            'payment_no'   => $this->generatePaymentNo(),
            'payment_type' => $r->payment_type,
            'amount'       => $r->amount,
            'remarks'      => $r->remarks,
        ]);

       
           return redirect()->back()->with('success', 'Payment saved!');
    }

    public function destroy($id)
    {
        VendorPayment::findOrFail($id)->delete();
        return response()->json(['message' => 'Payment deleted']);
    }

    private function generatePaymentNo()
    {
        $last = VendorPayment::orderByDesc('id')->first();
        if (!$last) return 'VP-0001';

        $num = (int) str_replace('VP-', '', $last->payment_no);
        return 'VP-' . str_pad($num + 1, 4, '0', STR_PAD_LEFT);
    }
}