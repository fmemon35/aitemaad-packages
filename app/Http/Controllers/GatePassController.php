<?php

namespace App\Http\Controllers;

use App\Models\GatePass;

class GatePassController extends Controller
{
    public function print($id)
    {
        $gp = GatePass::with('items.product')->findOrFail($id);

        if ($gp->type == 'tax') {
            return view('sales.print_gatepass_tax', compact('gp'));
        } else {
            return view('sales.print_gatepass_nontax', compact('gp'));
        }
    }
}