<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    // SHOW CUSTOMER LIST
    public function index()
    {
        $customers = Customer::orderBy('id', 'desc')->get();
        return view('customers.index', compact('customers'));
    }

    // STORE CUSTOMER
    public function store(Request $r)
    {
        // BASIC VALIDATION
        $r->validate([
            'name' => 'required|string|max:255',
        ]);

        // CASE-INSENSITIVE DUPLICATE NAME CHECK
        $name = trim(strtolower($r->name));

        $exists = Customer::whereRaw('LOWER(name) = ?', [$name])->exists();

        if ($exists) {
            return back()->withErrors([
                'name' => 'Customer with this name already exists'
            ])->withInput();
        }

        // CREATE CUSTOMER
        Customer::create([
            'name'            => ucwords($name),
            'city'            => $r->city,
            'area'            => $r->area,
            'phone'           => $r->phone,
            'st_number'       => $r->st_number,
            'ntn_number'      => $r->ntn_number,
            'opening_balance' => $r->opening_balance ?? 0,
            'balance'         => $r->opening_balance ?? 0, // ❤ IMPORTANT
        ]);

        return back()->with('success', 'Customer Added Successfully');
    }

    // UPDATE CUSTOMER
    public function update(Request $r)
    {
        $customer = Customer::find($r->customer_id);

        if (!$customer) {
            return back()->with('error', 'Customer not found');
        }

        // BASIC VALIDATION
        $r->validate([
            'name' => 'required|string|max:255',
        ]);

        // CASE-INSENSITIVE DUPLICATE CHECK (IGNORE CURRENT CUSTOMER)
        $name = trim(strtolower($r->name));

        $exists = Customer::whereRaw('LOWER(name) = ?', [$name])
            ->where('id', '!=', $customer->id)
            ->exists();

        if ($exists) {
            return back()->withErrors([
                'name' => 'Another customer with this name already exists'
            ])->withInput();
        }

        // OPENING BALANCE DIFFERENCE LOGIC
        $oldOpening = $customer->opening_balance;
        $newOpening = $r->opening_balance ?? 0;

        $difference = $newOpening - $oldOpening;
        $newBalance = $customer->balance + $difference;

        // UPDATE CUSTOMER
        $customer->update([
            'name'            => ucwords($name),
            'city'            => $r->city,
            'area'            => $r->area,
            'phone'           => $r->phone,
            'st_number'       => $r->st_number,
            'ntn_number'      => $r->ntn_number,
            'opening_balance' => $newOpening,
            'balance'         => $newBalance, // ❤ IMPORTANT
        ]);

        return back()->with('success', 'Customer Updated Successfully');
    }
}