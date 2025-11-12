<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:100|unique:products,name',
        'stock' => 'required|integer|min:0',
    ]);

    $product = Product::create($validated);

    $attributes = $request->input('stock_attributes', []);
    $product->stock_attributes()->sync($attributes);

    return response()->json([
        'success' => true,
        'message' => 'Produk berhasil ditambahkan!',
        'data' => $product->load('stock_attributes')
    ]);
}

public function update(Request $request, Product $product)
{
    $validated = $request->validate([
        'name' => 'required|string|max:100|unique:products,name,' . $product->id,
        'stock' => 'required|integer|min:0',
    ]);

    $product->update($validated);

    $attributes = $request->input('stock_attributes', []);
    $product->stock_attributes()->sync($attributes);

    return response()->json([
        'success' => true,
        'message' => 'Produk berhasil diperbarui!',
        'data' => $product->load('stock_attributes')
    ]);
}

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus!'
        ]);
    }
}
