<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $data = Product::all();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ], 200);
    }

    public function show($id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'status' => 'error',
            'message' => 'Product not found'
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'data' => $product
    ], 200);
}

    public function store(Request $request)
{
    $product = Product::create([
        'name' => $request->name,
        'price' => $request->price,
        'stock' => $request->stock,
        'sku' => $request->sku
    ]);

    return response()->json([
        'status' => 'success',
        'data' => $product
    ], 201);
}
public function update(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'status' => 'error',
            'message' => 'Product not found'
        ], 404);
    }

    $product->update([
        'name' => $request->name ?? $product->name,
        'price' => $request->price ?? $product->price,
        'stock' => $request->stock ?? $product->stock,
        'sku' => $request->sku ?? $product->sku,
    ]);

    return response()->json([
        'status' => 'success',
        'data' => $product
    ], 200);
}

public function destroy($id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'status' => 'error',
            'message' => 'Product not found'
        ], 404);
    }

    $product->delete();

    return response()->json([
        'status' => 'success',
        'message' => 'Product deleted successfully'
    ], 200);
}
}
