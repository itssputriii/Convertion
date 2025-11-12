<?php

namespace App\Http\Controllers;

use App\Models\StockAttribute;
use Illuminate\Http\Request;

class StockAttributeController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:stock_attributes,name',
            'stock' => 'required|integer|min:0',
        ]);

        $attribute = StockAttribute::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Atribut stok berhasil ditambahkan!',
            'data' => $attribute
        ]);
    }

    public function update(Request $request, StockAttribute $stock_attribute)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:stock_attributes,name,' . $stock_attribute->id,
            'stock' => 'required|integer|min:0',
        ]);

        $stock_attribute->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Atribut stok berhasil diperbarui!',
            'data' => $stock_attribute
        ]);
    }

    public function destroy(StockAttribute $stock_attribute)
    {
        $stock_attribute->delete();

        return response()->json([
            'success' => true,
            'message' => 'Atribut stok berhasil dihapus!'
        ]);
    }
}
