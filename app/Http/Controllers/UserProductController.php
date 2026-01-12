<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class UserProductController extends Controller
{
    public function index(Request $request)
{
    $query = Product::where('status', 'active');

    if ($request->filled('product_id')) {
        $query->where('id', $request->product_id);
    }

    if ($request->filled('keyword')) {
        $query->where('keyword', 'like', '%' . $request->keyword . '%');
    }

    if ($request->filled('market')) {
        $query->where('market', $request->market);
    }

    $products = $query->orderByDesc('updated_at')
        ->paginate(50)
        ->withQueryString();

    return view('userproducts.products', compact('products'));
}


    public function show(Product $product)
{
    abort_if($product->status !== 'active', 404);
    return view('userproducts.show', compact('product'));
}

}
