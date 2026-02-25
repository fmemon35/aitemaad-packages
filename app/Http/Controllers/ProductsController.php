<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;

class ProductsController extends Controller
{
    // SHOW PRODUCT LIST
    public function index()
    {
        $products = Products::orderBy('id', 'desc')->get();
        return view('admin_panel.products.index', compact('products'));
    }

    // STORE PRODUCT
    public function store(Request $r)
    {
        Products::create([
            'name'         => $r->name,
            'category'     => $r->category,
            'unit'         => $r->unit,
            'default_rate' => $r->default_rate,
            'rate'         => $r->rate,
        ]);

        return back()->with('success', 'Product Added Successfully');
    }

    // UPDATE PRODUCT
    public function update(Request $r)
    {
        Products::where('id', $r->product_id)->update([
            'name'         => $r->name,
            'category'     => $r->category,
            'unit'         => $r->unit,
            'default_rate' => $r->default_rate,
            'rate'         => $r->rate,
        ]);

        return back()->with('success', 'Product Updated Successfully');
    }
}