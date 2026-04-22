<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductConroller extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();

        return view('product.index', compact('products'));
    }
public function create()
    {
        $categories = Category::all();
        return view('products.create', ['categories' => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'price' => 'required|integer|max:200',
            'category_id' => 'required|integer|max:200',
        ]);

        Product::create($validated);
        
        return redirect()->route('product.index');
    }
}
