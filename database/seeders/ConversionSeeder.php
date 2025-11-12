<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Conversion;
use App\Models\Product;
use App\Models\StockAttribute;

class ConversionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hoodie = Product::where('name', 'Hoodie Long Pastel Pink')->first();
        $tunik = Product::where('name', 'Tunik Panjang Pastel Peach')->first();
        $cardigan = Product::where('name', 'Outer Cardigan Panjang Cream')->first();

        $satinPutih = StockAttribute::where('name', 'Satin Putih')->first();
        $katunPink = StockAttribute::where('name', 'Katun Pastel Pink')->first();
        $cream = StockAttribute::where('name', 'Cream')->first();
        $sizeM = StockAttribute::where('name', 'M')->first();

        $conversions = [
            ['product' => $hoodie, 'attribute' => $katunPink, 'quantity_needed' => 2],
            ['product' => $hoodie, 'attribute' => $sizeM, 'quantity_needed' => 1],
            ['product' => $tunik, 'attribute' => $satinPutih, 'quantity_needed' => 3],
            ['product' => $tunik, 'attribute' => $sizeM, 'quantity_needed' => 1],
            ['product' => $cardigan, 'attribute' => $cream, 'quantity_needed' => 2],
            ['product' => $cardigan, 'attribute' => $sizeM, 'quantity_needed' => 1],
        ];

        foreach ($conversions as $conv) {
            Conversion::updateOrCreate(
                [
                    'product_id' => $conv['product']->id,
                    'attribute_id' => $conv['attribute']->id
                ],
                ['quantity_needed' => $conv['quantity_needed']]
            );
        }
    }
}
