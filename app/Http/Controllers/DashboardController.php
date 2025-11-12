<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Validation\ValidationException;
// use Carbon\Carbon;
// use App\Models\Product;
// use App\Models\StockAttribute;
// use App\Models\Conversion;
// use App\Models\ConversionProcess;

class DashboardController extends Controller
{
    /**
     * Halaman utama konversi
     */
    // public function index()
    // {
    //     $products = Product::all();
    //     $stockAttributes = StockAttribute::all();
    //     $conversions = Conversion::with(['stockAttribute', 'product'])->get();

    //     return view('conversions.index', compact('products', 'stockAttributes', 'conversions'));
    // }

    // // ======================
    // //   CRUD: PRODUCT
    // // ======================

    // public function storeProduct(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'stock' => 'nullable|integer|min:0',
    //     ]);

    //     $product = Product::create([
    //         'name' => $validated['name'],
    //         'stock' => $validated['stock'] ?? 0,
    //     ]);

    //     return response()->json(['success' => true, 'data' => $product]);
    // }

    // public function updateProduct(Request $request, $id)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'stock' => 'nullable|integer|min:0',
    //     ]);

    //     $product = Product::findOrFail($id);
    //     $product->update($validated);

    //     return response()->json(['success' => true, 'data' => $product]);
    // }

    // public function deleteProduct($id)
    // {
    //     $product = Product::findOrFail($id);
    //     $product->delete();

    //     return response()->json(['success' => true]);
    // }

    // // ======================
    // //   CRUD: ATTRIBUTE
    // // ======================

    // public function storeAttribute(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'stock' => 'required|integer|min:0',
    //     ]);

    //     $attr = StockAttribute::create($validated);

    //     return response()->json(['success' => true, 'data' => $attr]);
    // }

    // public function updateAttribute(Request $request, $id)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'stock' => 'required|integer|min:0',
    //     ]);

    //     $attr = StockAttribute::findOrFail($id);
    //     $attr->update($validated);

    //     return response()->json(['success' => true, 'data' => $attr]);
    // }

    // public function deleteAttribute($id)
    // {
    //     $attr = StockAttribute::findOrFail($id);
    //     $attr->delete();

    //     return response()->json(['success' => true]);
    // }

    // // ======================
    // //   PRODUKSI PRODUK
    // // ======================

    // /**
    //  * Proses pembuatan produk baru (mengurangi bahan, menambah stok produk)
    //  */
    // public function produceProduct(Request $request, $id)
    // {
    //     $request->validate([
    //         'quantity' => 'required|integer|min:1',
    //     ]);

    //     $quantityToProduce = (int) $request->input('quantity');

    //     $product = Product::findOrFail($id);
    //     $conversions = Conversion::where('product_id', $id)->with('stockAttribute')->get();

    //     if ($conversions->isEmpty()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Produk ini belum memiliki definisi bahan di tabel konversi.',
    //         ], 422);
    //     }

    //     // Hitung kebutuhan total per atribut
    //     $needed = [];
    //     foreach ($conversions as $conv) {
    //         $attrId = $conv->attribute_id;
    //         $needed[$attrId] = ($needed[$attrId] ?? 0) + ($conv->quantity_needed * $quantityToProduce);
    //     }

    //     try {
    //         $process = DB::transaction(function () use ($needed, $product, $quantityToProduce) {
    //             $attributeIds = array_keys($needed);
    //             $attributes = StockAttribute::whereIn('id', $attributeIds)->lockForUpdate()->get()->keyBy('id');

    //             // Validasi stok cukup
    //             foreach ($needed as $attrId => $totalNeeded) {
    //                 $attr = $attributes->get($attrId);
    //                 if (!$attr) {
    //                     throw ValidationException::withMessages([
    //                         'attribute' => "Atribut dengan ID {$attrId} tidak ditemukan.",
    //                     ]);
    //                 }
    //                 if ($attr->stock < $totalNeeded) {
    //                     throw ValidationException::withMessages([
    //                         'attribute' => "Stok bahan '{$attr->name}' tidak mencukupi. Dibutuhkan {$totalNeeded}, tersisa {$attr->stock}.",
    //                     ]);
    //                 }
    //             }

    //             // Kurangi stok bahan
    //             foreach ($needed as $attrId => $totalNeeded) {
    //                 $attr = $attributes->get($attrId);
    //                 $attr->stock -= $totalNeeded;
    //                 $attr->save();
    //             }

    //             // Tambah stok produk
    //             $product->stock += $quantityToProduce;
    //             $product->save();

    //             // Catat proses konversi
    //             $process = ConversionProcess::create([
    //                 'product_id' => $product->id,
    //                 'quantity_made' => $quantityToProduce,
    //                 'used_attributes' => $needed,
    //                 'processed_at' => Carbon::now(),
    //             ]);

    //             // Muat ulang data terkini
    //             $updatedAttributes = StockAttribute::whereIn('id', array_keys($needed))
    //                 ->get(['id', 'stock'])
    //                 ->keyBy('id');

    //             return [
    //                 'process' => $process,
    //                 'product' => $product,
    //                 'updated_attributes' => $updatedAttributes,
    //             ];
    //         });

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Produksi berhasil dilakukan.',
    //             'process' => $process['process'],
    //             'product' => $process['product'],
    //             'updated_attributes' => $process['updated_attributes'],
    //         ]);
    //     } catch (ValidationException $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->validator->errors()->first(),
    //         ], 422);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Terjadi kesalahan saat memproses produksi: ' . $e->getMessage(),
    //         ], 500);
    //     }
    // }
}
