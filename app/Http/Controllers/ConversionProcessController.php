<?php

namespace App\Http\Controllers;

use App\Models\Conversion;
use App\Models\ConversionProcess;
use App\Models\StockAttribute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConversionProcessController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'conversion_id' => 'required|exists:conversions,id',
            'quantity_made' => 'required|integer|min:1',
            'used_attributes' => 'required|array',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $usedAttributes = $request->used_attributes;

                $process = ConversionProcess::create([
                    'conversion_id' => $request->conversion_id,
                    'quantity_made' => $request->quantity_made,
                    'used_attributes' => json_encode($usedAttributes),
                ]);

                foreach ($usedAttributes as $attrId => $qtyUsed) {
                    $attribute = StockAttribute::findOrFail($attrId);
                    $attribute->decrement('stock', $qtyUsed);
                }

                $conversion = Conversion::with('product')->findOrFail($request->conversion_id);
                $conversion->product->increment('stock', $request->quantity_made);
            });

            $conversion = Conversion::with(['product', 'process'])->findOrFail($request->conversion_id);

            $newRow = view('partials.conversion_row', compact('conversion'))->render();

            return response()->json([
                'success' => true,
                'message' => 'Proses konversi berhasil dilakukan!',
                'new_row' => $newRow
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses konversi: '.$e->getMessage()
            ], 500);
        }
    }
}
