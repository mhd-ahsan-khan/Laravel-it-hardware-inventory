<?php
// app/Http/Controllers/ProductTypeController.php
namespace App\Http\Controllers;

use App\Models\ProductType;
use Illuminate\Http\Request;

class ProductTypeController extends Controller
{
    public function index()
    {
        $types = ProductType::orderBy('name')->get();
        // $types = ProductType::active()->orderBy('name')->pluck('name');
        // show all incl. inactive if you want
        return view('product_types.index', compact('types'));
    }
    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required','string','max:255','unique:product_types,name']]);
        ProductType::create($data);
        return back()->with('success','Type added.');
    }

    public function destroy(ProductType $productType)
    {
        $productType->delete();
        return back()->with('success','Type deleted.');
    }

    
public function archive(ProductType $productType)
{
    $productType->update(['is_active'=>0]);
    return back()->with('success','Type archived.');
}

public function restore(ProductType $productType)
{
    $productType->update(['is_active'=>1]);
    return back()->with('success','Type restored.');
}
}
