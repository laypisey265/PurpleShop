<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ShopController extends Controller
{
    // Display all products
    public function index(Request $request)
    {
        $query = Product::with('category')
            ->where('status', true)
            ->where('stock', '>', 0);

        // Search products
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('status', true)->get();

        return view('shop.index', compact('products', 'categories'));
    }

    // Product Details
    public function show(Product $product)
    {
        abort_unless($product->status, 404);

        $product->load('category');

        $relatedProducts = Product::with('category')
            ->where('status', true)
            ->where('stock', '>', 0)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'relatedProducts'));
    }
}
