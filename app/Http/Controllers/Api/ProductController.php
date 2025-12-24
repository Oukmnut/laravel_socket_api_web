<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Events\ProductUpdated;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(Product::all());
    }

    public function store(Request $request)
    {
        $product = Product::create($request->all());

        event(new ProductUpdated('created', $product));

        return response()->json([
            'message' => 'Product created',
            'data' => $product
        ], 201);
    }

    public function show(Product $product)
    {
        return response()->json($product);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($request->all());

        event(new ProductUpdated('updated', $product));

        return response()->json([
            'message' => 'Product updated',
            'data' => $product
        ]);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        event(new ProductUpdated('deleted', $product));

        return response()->json([
            'message' => 'Product deleted'
        ]);
    }
}
