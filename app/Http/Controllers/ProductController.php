<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index', [
            'products' => Product::orderBy('name')->get()
        ]);
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:255|unique:products,sku',
            'sale_price' => 'required|numeric|min:0',
            'purchase_price' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'reorder_threshold' => 'required|integer|min:0',
            'is_for_sale' => 'nullable|boolean',
        ]);

        // Handle checkbox value
        $validated['is_for_sale'] = $request->has('is_for_sale');

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product added successfully.');
    }

    // We will implement show, edit, update, and destroy later as needed.
    public function show(Product $product) { return redirect()->route('products.index'); }
    public function edit(Product $product) { /* To be implemented */ }
    public function update(Request $request, Product $product) { /* To be implemented */ }
    public function destroy(Product $product) { /* To be implemented */ }
}