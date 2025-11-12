<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Hoodie Long Pastel Pink',
                'description' => 'Hoodie panjang warna pastel pink, nyaman untuk casual dan tetap modest.',
                'image' => null,
                'stock' => 12
            ],
            [
                'name' => 'Tunik Panjang Pastel Peach',
                'description' => 'Tunik panjang warna pastel peach, modest dan stylish untuk outfit santai.',
                'image' => null,
                'stock' => 12
            ],
            [
                'name' => 'Outer Cardigan Panjang Cream',
                'description' => 'Cardigan panjang warna cream, bisa dipadukan dengan gamis atau tunik favoritmu.',
                'image' => null,
                'stock' => 18
            ]
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['name' => $product['name']], 
                $product 
            );
        }
    }
}
