<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // عرض كل المنتجات
    public function index()
    {
        // Allow both admin and employee roles
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'employee') {
            abort(403, 'Unauthorized');
        }
        
        $products = Product::all();
        return view('products.index', compact('products'));
    }
    
    public function create()
    {
        // Allow both admin and employee roles
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'employee') {
            abort(403, 'Unauthorized');
        }
        return view('products.create');
    }

    public function store(Request $request)
    {
        // Allow both admin and employee roles
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'employee') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')->with('success', 'Product added successfully!');
    }

    public function edit(Product $product)
    {
        // Allow both admin and employee roles
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'employee') {
            abort(403, 'Unauthorized');
        }
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        // Allow both admin and employee roles
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'employee') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        // Allow both admin and employee roles
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'employee') {
            abort(403, 'Unauthorized');
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }
}