<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\Product;

class CustomerController extends Controller
{
    // List + date filter (by item purchase date from pivot)
    public function index(Request $request)
    {
        $start = $request->query('start');
        $end   = $request->query('end');

        $query = Customer::query()
            ->leftJoin('customer_product', 'customers.id', '=', 'customer_product.customer_id')
            ->leftJoin('products', 'products.id', '=', 'customer_product.product_id');

        if ($start && $end) {
            $query->whereBetween('customer_product.created_at', [
                $start . ' 00:00:00',
                $end   . ' 23:59:59',
            ]);
        }

        $customers = $query->groupBy('customers.id')
            ->select([
                'customers.*',
                DB::raw('COALESCE(SUM(customer_product.qty),0) as items_count'),
                DB::raw('COALESCE(SUM(customer_product.qty * COALESCE(customer_product.price_at_sale, products.price)), 0) as total_spent'),
                DB::raw('MAX(customer_product.created_at) as last_purchase_at'),
            ])
            ->orderByDesc('customers.created_at')
            ->get();

        return view('customers.index', compact('customers', 'start', 'end'));
    }

    // Invoice-like detail
    public function show(Customer $customer)
    {
        $customer->load(['products' => function ($q) {
            $q->select('products.id', 'name', 'price_at_sale')
                ->withPivot('qty', 'created_at');
        }]);

        return view('customers.show', compact('customer'));
    }
    public function invoicePdf(Customer $customer)
    {
        $customer->load(['products' => function ($q) {
            $q->select('products.id', 'name', 'price')
                ->withPivot('qty', 'created_at', 'price_at_sale'); // price_at_sale optional
        }]);
        return Pdf::loadView('customers.invoice-pdf', ['customer' => $customer])
            ->download('invoice_' . $customer->id . '.pdf');
        return 'ok'; // 1) If this works, route is fine
        // $customer->load(['products' => fn($q)=>$q->select('products.id','name','price')->withPivot('qty','created_at','price_at_sale')]);
        // return view('customers.invoice-pdf', compact('customer')); // 2) If this works, Blade is fine
        //   $customer->load(['products' => fn($q)=>$q->select('products.id','name','price')->withPivot('qty','created_at','price_at_sale')]);
        //     return Pdf::loadView('customers.invoice-pdf', compact('customer'))->download("invoice_{$customer->id}.pdf");

    }




    // 
    // CustomerController.php
    public function exchangeForm(Customer $customer, Product $product)
    {
        // show available products for replacement
        $products = Product::where('is_active', 1)->where('stock', 1)->get();
        return view('customers.exchange', compact('customer', 'product', 'products'));
    }
    public function exchange(Request $request, Customer $customer, Product $product)
{
    $data = $request->validate([
        'new_product_id' => 'required|exists:products,id',
    ]);

    $newProduct = Product::findOrFail($data['new_product_id']);

    // 1) Same product selected? Block.
    if ($newProduct->id === $product->id) {
        return back()->withErrors('You selected the same product. Choose a different item.');
    }

    // 2) Customer already has a line with the new product? Block.
    $alreadyHas = $customer->products()->where('products.id', $newProduct->id)->exists();
    if ($alreadyHas) {
        return  redirect()
        ->route('customers.show', $customer)
        ->withErrors('Customer already has this product in the order. Choose a different item.');
    }

    // 3) Find the existing line to replace
    $relation = $customer->products()->find($product->id);
    if (!$relation) {
        return  redirect()
        ->route('customers.show', $customer)
        ->withErrors('This product is not in the customer’s order.');
    }
    $pivot = $relation->pivot;

    return DB::transaction(function () use ($customer, $product, $newProduct, $pivot) {
        // restore old stock
        $product->increment('quantity', $pivot->qty);

        // check and deduct new stock
        if ($newProduct->quantity < $pivot->qty) {
            return back()->withErrors('Not enough stock for replacement.');
        }
        $newProduct->decrement('quantity', $pivot->qty);

        // update pivot to the new product
        $pivot->product_id    = $newProduct->id;
        $pivot->price_at_sale = $newProduct->price;
        $pivot->save();

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Item exchanged successfully.');
    });
}


    // 
}
