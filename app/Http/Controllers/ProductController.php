<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'keyword' => 'required|string',
            'amz_sold_by' => 'required|string',
            'commission' => 'required|numeric',
            'market' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
    $image = $request->file('image');
    $name = time() . '_' . $image->getClientOriginalName();

    $destination = public_path('storage/products');

    if (!file_exists($destination)) {
        mkdir($destination, 0755, true);
    }

    $image->move($destination, $name);

    $imagePath = 'products/' . $name;
}

        Product::create([
            'image' => $imagePath,
            'keyword' => $request->keyword,
            'brand_name' => $request->brand_name,
            'amz_sold_by' => $request->amz_sold_by,
            'product_link' => $request->product_link,
            'seller' => $request->seller,
            'product_price' => $request->product_price,
            'commission' => $request->commission,
            'market' => $request->market,
            'sales_limit_per_day' => $request->sales_limit_per_day ?? 2,
            'sales_limit_overall' => $request->sales_limit_overall ?? 10,
            'refund_conditions' => $request->refund_conditions,
            'commission_conditions' => $request->commission_conditions,
            'instructions' => $request->instructions,
            'picture_video_instructions' => $request->picture_video_instructions,
        ]);


        return back()->with('success', 'Product added successfully!')->withInput();
    }

  public function active(Request $request)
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

    if ($request->filled('seller')) {
    $query->where('seller', 'like', '%' . $request->seller . '%');
}


    $products = $query->orderByDesc('updated_at')->paginate(50)->withQueryString();


    return view('products.activeproducts', compact('products'));
}





    public function destroy(Product $product)
    {
        // Soft delete the product
        $product->delete();

        return redirect()->route('activeproducts')->with('success', 'Product Deleted successfully!');
    }


    public function restore($id)
{
    $product = Product::onlyTrashed()->findOrFail($id);
    $product->restore();

    return redirect()->route('deletedproducts')
        ->with('success', 'Product restored successfully!');
}

public function forceDelete($id)
{
    $product = Product::onlyTrashed()->findOrFail($id);

    // Delete image permanently
    if ($product->image) {
        Storage::disk('public')->delete($product->image);
    }

    $product->forceDelete();

    return redirect()->route('deletedproducts')
        ->with('success', 'Product permanently deleted!');
}

 public function deletedProducts(Request $request)
{
    $query = Product::onlyTrashed();

    if ($request->product_id) {
        $query->where('id', $request->product_id);
    }
    if ($request->keyword) {
        $query->where('keyword', 'like', "%{$request->keyword}%");
    }

    $deletedProducts = $query->orderByDesc('updated_at')->paginate(50);

    $deletedCount = Product::onlyTrashed()->count(); // total deleted products

    return view('products.deletedproducts', compact('deletedProducts', 'deletedCount'));
}

    // Show disabled products
 public function disabledProducts(Request $request)
{
    $query = Product::where('status', 'disabled');

    if ($request->product_id) {
        $query->where('id', $request->product_id);
    }
    if ($request->keyword) {
        $query->where('keyword', 'like', "%{$request->keyword}%");
    }

    $disabledProducts = $query->orderByDesc('updated_at')->paginate(50);


    return view('products.disabledproducts', compact('disabledProducts'));
}


    // Disable a product
    public function disable($id)
    {
        $product = Product::findOrFail($id);
        $product->status = 'disabled';
        $product->save();

        return redirect()->back()->with('success', 'Product disabled successfully!');
    }

    public function activate($id)
    {
        $product = Product::findOrFail($id);
        $product->status = 'active';
        $product->save();

        return redirect()->back()->with('success', 'Product activated successfully!');
    }

    public function show(Product $product)
{
    return view('products.viewproduct', compact('product'));
}

public function edit(Product $product, Request $request)
{
    $from = $request->query('from', 'active');
    return view('products.editproduct', compact('product', 'from'));
}


public function update(Request $request, Product $product)
{
    $request->validate([
        'keyword' => 'required',
        'amz_sold_by' => 'required',
        'commission' => 'required|numeric',
        'market' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // Image handling
    $imagePath = $product->image;

    if ($request->hasFile('image')) {

        // delete old image
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $imagePath = $request->file('image')->store('products', 'public');
    }
    $product->update([
        'image' => $imagePath,
        'keyword' => $request->keyword,
        'brand_name' => $request->brand_name,
        'amz_sold_by' => $request->amz_sold_by,
        'product_link' => $request->product_link,
        'seller' => $request->seller,
        'product_price' => $request->product_price,
        'commission' => $request->commission,
        'market' => $request->market,
        'sales_limit_per_day' => $request->sales_limit_per_day ?? 2,
        'sales_limit_overall' => $request->sales_limit_overall ?? 10,
        'refund_conditions' => $request->refund_conditions,
        'commission_conditions' => $request->commission_conditions,
        'instructions' => $request->instructions,
        'picture_video_instructions' => $request->picture_video_instructions,
    ]);

    if ($request->from === 'disabled') {
        return redirect()
            ->route('disabledproducts')
            ->with('success', 'Product updated successfully!');
    }

    return redirect()
        ->route('activeproducts')
        ->with('success', 'Product updated successfully!');
}


}
