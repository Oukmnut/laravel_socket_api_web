<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index() {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create() {
        return view('products.create');
    }

    public function store(Request $request) {
        $product = Product::create($request->all());

        // emit socket event
        event(new \App\Events\ProductUpdated('created', $product));

        return redirect()->route('products.index');
    }

    public function edit(Product $product) {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product) {
        $product->update($request->all());

        event(new \App\Events\ProductUpdated('updated', $product));

        return redirect()->route('products.index');
    }

    public function destroy(Product $product) {
        $product->delete();
        event(new \App\Events\ProductUpdated('deleted', $product));

        return redirect()->route('products.index');
    }
}
