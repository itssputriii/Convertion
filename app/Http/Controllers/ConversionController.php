<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockAttribute;
use App\Models\Conversion;
use App\Models\ConversionProcess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConversionController extends Controller
{
    public function index()
    {
        $products = Product::with('stock_attributes')->get();
        $attributes = StockAttribute::all();
        $conversions = Conversion::with(['product', 'process'])->latest()->get();

        return view('conversions.index', compact('products', 'attributes', 'conversions'));
    }

    public function edit($id)
    {
        $conversion = Conversion::with('process')->findOrFail($id);
        $usedAttributes = $conversion->process ? json_decode($conversion->process->used_attributes, true) : [];
        return response()->json([
            'used_attributes' => $usedAttributes,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $usedAttributes = json_decode($request->used_attributes, true) ?? [];

            $conversion = Conversion::create([
                'product_id' => $request->product_id,
                'quantity_needed' => $request->quantity,
            ]);

            ConversionProcess::create([
                'conversion_id' => $conversion->id,
                'quantity_made' => $request->quantity,
                'used_attributes' => json_encode($usedAttributes),
            ]);

            $product = Product::findOrFail($request->product_id);
            $product->increment('stock', $request->quantity);

            foreach ($usedAttributes as $attrId => $qty) {
                $attribute = StockAttribute::find($attrId);
                if ($attribute && $qty > 0) {
                    $attribute->decrement('stock', $qty);
                }
            }

            DB::commit();

            $newRow = view('partials.conversion_row', ['conversion' => $conversion->load('product', 'process')])->render();

            return response()->json([
                'success' => true,
                'message' => 'Konversi berhasil ditambahkan!',
                'new_row' => $newRow,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $conversion = Conversion::with('process')->findOrFail($id);
            $process = $conversion->process;

            $usedAttributes = json_decode($request->used_attributes ?? '[]', true);

            if ($process) {
                $oldUsed = json_decode($process->used_attributes ?? '[]', true);
                foreach ($oldUsed as $attrId => $qty) {
                    $attr = StockAttribute::find($attrId);
                    if ($attr && $qty > 0) $attr->increment('stock', $qty);
                }
                $conversion->product->decrement('stock', $process->quantity_made);
            }

            $conversion->update([
                'product_id' => $request->product_id,
                'quantity_needed' => $request->quantity,
            ]);

            if (!$process) {
                $process = new ConversionProcess(['conversion_id' => $conversion->id]);
            }
            $process->quantity_made = $request->quantity;
            $process->used_attributes = json_encode($usedAttributes);
            $process->save();

            foreach ($usedAttributes as $attrId => $qty) {
                $attr = StockAttribute::find($attrId);
                if ($attr && $qty > 0) $attr->decrement('stock', $qty);
            }

            $conversion->product->increment('stock', $request->quantity);

            DB::commit();

            $updatedRow = view('partials.conversion_row', ['conversion' => $conversion->load('product','process')])->render();

            return response()->json([
                'success' => true,
                'message' => 'Konversi berhasil diperbarui!',
                'updated_row' => $updatedRow,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        $conversion = Conversion::with('process')->find($id);

        if (!$conversion) {
            return response()->json([
                'success' => false,
                'message' => 'Konversi tidak ditemukan atau sudah dihapus!'
            ], 404);
        }

        try {
            $process = $conversion->process;

            if ($process) {
                $usedAttributes = json_decode($process->used_attributes ?? '[]', true);
                foreach ($usedAttributes as $attrId => $qty) {
                    $attr = StockAttribute::find($attrId);
                    if ($attr && $qty > 0) $attr->increment('stock', $qty);
                }
                $conversion->product->decrement('stock', $process->quantity_made);
                $process->delete();
            }

            $conversion->delete();

            return response()->json(['success' => true, 'message' => 'Konversi berhasil dihapus!']);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
