<?php

namespace App\Http\Controllers;

use App\Models\Ledger;
use App\Models\Customer;

class LedgerController extends Controller
{
    public function index()
    {
        return view('ledger.index', [
            'customers' => Customer::all()
        ]);
    }

    public function show($id)
    {
        $entries = Ledger::where('customer_id', $id)->orderBy('id')->get();
        return view('ledger.show', compact('entries'));
    }
}