<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StockAttribute;

class StockAttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $attributes = [
            ['name' => 'Satin Putih',       'stock' => 50],
            ['name' => 'Katun Pastel Pink', 'stock' => 40],
            ['name' => 'Voal Lavender',     'stock' => 30],
            ['name' => 'Pastel Peach',      'stock' => 60],
            ['name' => 'Cream',             'stock' => 70],
            ['name' => 'Lavender Soft',     'stock' => 40],
            ['name' => 'Navy',              'stock' => 50],

            ['name' => 'S',                 'stock' => 100],
            ['name' => 'M',                 'stock' => 100],
            ['name' => 'L',                 'stock' => 100],
            ['name' => 'XL',                'stock' => 50],
        ];

        foreach ($attributes as $attribute) {
            StockAttribute::updateOrCreate(
                ['name' => $attribute['name']], 
                ['stock' => $attribute['stock']] 
            );
        }
    }
}
