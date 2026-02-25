<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Carbon\Carbon;

class CategoryController extends Controller
{
    public function category()
    {
        $all_categories = Category::orderBy('id', 'desc')->get();

        return view('admin_panel.category.category', [
            'all_categories' => $all_categories
        ]);
    }

    public function store_category(Request $request)
    {
        Category::create([
            'name'    => $request->category,
            'category' => $request->category_urdu,
        ]);

        return redirect()->back()->with('success', 'Product Added Successfully');
    }

    public function update_category(Request $request)
    {
        Category::where('id', $request->category_id)->update([
            'name'      => $request->category_name,
            'category'  => $request->category_urdu,
            'updated_at'=> Carbon::now(),
        ]);

        return redirect()->back()->with('success', 'Product Updated Successfully');
    }
}