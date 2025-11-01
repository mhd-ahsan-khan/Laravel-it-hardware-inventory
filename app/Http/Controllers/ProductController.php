<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function index()
    {
        // $products = \App\Models\Product::latest()->get();
        $products = \App\Models\Product::where('is_active', 1)->latest()->get();
        return view('products.index', compact('products'));
    }

    //
    public function create()
    {
        // $types = \App\Models\ProductType::orderBy('name')->pluck('name');
        $types = \App\Models\ProductType::where('is_active', 1)->orderBy('name')->pluck('name');
        return view('products.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'type'  => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'between:0,999999.99'],
            'stock' => ['required', 'boolean'],
            'quantity' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:255'],


        ]);

        Product::create($validated);

        return redirect()->back()->with('success', 'Product saved!');
    }




    // 
    public function edit(\App\Models\Product $product)
    {
        $types = \App\Models\ProductType::orderBy('name')->pluck('name');
        return view('products.edit', compact('product', 'types'));
    }

    public function update(Request $request, \App\Models\Product $product)
    {
        $data = $request->validate([
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'integer', 'min:0'],
            'stock'       => ['required', 'boolean'],
            'quantity'    => ['required', 'integer', 'min:0'],
        ]);

        $product->update($data);
        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    public function archive(\App\Models\Product $product)
    {
        $product->update(['is_active' => 0]);
        return redirect()->route('products.index')->with('success', 'Product archived.');
    }
    public function restore(\App\Models\Product $product)
    {
        $product->update(['is_active' => 1]);
        return back()->with('success', 'Product restored.');
    }
}
