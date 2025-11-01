<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create()
    {
        return view('orders.create');
    }

    // AJAX search by product name
    public function search(Request $request)
    {
        // $products = \App\Models\Product::where('is_active', 1)->latest()->get();
        $q = $request->get('q', '');
        $products = \App\Models\Product::query()
            ->where('stock', 1)               // only in-stock
            ->where('quantity', '>', 0)       // and with qty
            ->where('is_active', 1)
            ->when($q, fn($qq) => $qq->where('name','like',"%{$q}%"))
            ->limit(10)
            ->get(['id','name','type','price','quantity']);
        return response()->json($products);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => ['required','string','max:255'],
            'number'    => ['required','string','max:50'],
            'items'     => ['required','array','min:1'],     // array of product_id => qty
            'items.*'   => ['integer','min:1'],
        ]);

        DB::transaction(function () use ($validated) {
            $customer = Customer::create([
                'name' => $validated['name'],
                'number' => $validated['number'],
            ]);

            foreach ($validated['items'] as $productId => $qty) {
                $product = Product::lockForUpdate()->findOrFail($productId);
                

                if ($product->quantity < $qty) {
                    abort(422, "Not enough stock for {$product->name}");
                }

                // attach to pivot
                // $customer->products()->attach($product->id, ['qty' => $qty]);
                $customer->products()->attach($product->id, ['qty'=>$qty, 'price_at_sale'=>$product->price]);
                


                // decrement stock
                $product->decrement('quantity', $qty);
                $product->refresh();
                if ($product->quantity <= 0 && $product->stock) {
                    $product->stock = 0;
                    $product->save();
                }
            }
        });

        // return redirect()->route('orders.create')->with('success','Order created & stock updated.');
        return redirect()->route('orders.success');
    }

    public function success()
    {
        return view('orders.success');
    }
}
