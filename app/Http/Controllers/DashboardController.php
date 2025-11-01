<?php
// app/Http/Controllers/DashboardController.php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $startOfMonth = now()->startOfMonth();

        // If you saved price_at_sale on pivot, swap products.price -> COALESCE(customer_product.price_at_sale, products.price)
        $todaySales = DB::table('customer_product')
            ->join('products','products.id','=','customer_product.product_id')
            ->whereDate('customer_product.created_at', $today)
            ->sum(DB::raw('customer_product.qty * products.price'));

        $mtdSales = DB::table('customer_product')
            ->join('products','products.id','=','customer_product.product_id')
            ->whereBetween('customer_product.created_at', [$startOfMonth, now()])
            ->sum(DB::raw('customer_product.qty * products.price'));

        $totalInventory = Product::sum('quantity');

        return view('dashboard.index', compact('todaySales','mtdSales','totalInventory'));
    }
}
