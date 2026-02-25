<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Models\VendorPurchase;
use App\Models\VendorPayment;
use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;

class VendorLedgerController extends Controller
{



public function index(Request $r)
{
    $vendorId = $r->vendor_id;
    $fromDate = $r->from_date;
    $toDate   = $r->to_date;

    // ✅ ADD THIS
    $vendors = Vendor::orderBy('name')->get();

    // agar vendor select hi nahi hua
    if (!$vendorId) {
    $vendorId = null;
    $fromDate = null;
    $toDate   = null;
    $rows = [];
    $openingBalance = 0;
    $vendor = null;

    return view('vendor_ledger.index', compact(
        'vendors',
        'vendorId',
        'fromDate',
        'toDate',
        'rows',
        'openingBalance',
        'vendor'
    ));
}

    $vendor = Vendor::findOrFail($vendorId);

    /* ================= OPENING BALANCE ================= */

    $vendorOpening = $vendor->opening_balance ?? 0;

    $purchaseBefore = VendorPurchase::where('vendor_id', $vendorId)
        ->whereDate('purchase_date', '<', $fromDate)
        ->sum('grand_total');

    $paymentBefore = VendorPayment::where('vendor_id', $vendorId)
        ->whereDate('payment_date', '<', $fromDate)
        ->sum('amount');

    $openingBalance = $vendorOpening + $purchaseBefore - $paymentBefore;

    /* ================= LEDGER ROWS ================= */

    $rows = [];

    $purchases = VendorPurchase::where('vendor_id', $vendorId)
        ->whereBetween('purchase_date', [$fromDate, $toDate])
        ->get();

    foreach ($purchases as $p) {
        $rows[] = [
            'date'   => $p->purchase_date,
            'ref'    => $p->purchase_no,
            'desc'   => 'Purchase',
            'debit'  => $p->grand_total,
            'credit' => 0,
        ];
    }

    $payments = VendorPayment::where('vendor_id', $vendorId)
        ->whereBetween('payment_date', [$fromDate, $toDate])
        ->get();

    foreach ($payments as $pay) {
        $rows[] = [
            'date'   => $pay->payment_date,
            'ref'    => $pay->id,
            'desc'   => 'Payment',
            'debit'  => 0,
            'credit' => $pay->amount,
        ];
    }

    usort($rows, fn($a,$b) => strtotime($a['date']) <=> strtotime($b['date']));

    $balance = $openingBalance;
    foreach ($rows as &$row) {
        $balance += $row['debit'];
        $balance -= $row['credit'];
        $row['balance'] = $balance;
    }

    return view('vendor_ledger.index', compact(
        'vendors',
        'vendor',
        'vendorId',
        'fromDate',
        'toDate',
        'openingBalance',
        'rows'
    ));
}
}