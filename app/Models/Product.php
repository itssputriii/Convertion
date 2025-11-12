<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'name',
        'description',
        'image',
        'stock'
    ];

    public function conversions()
    {
        return $this->hasMany(Conversion::class);
    }

    public function stock_attributes()
    {
        return $this->belongsToMany(StockAttribute::class, 'product_stock_attribute', 'product_id', 'stock_attribute_id');
    }

    public function conversionProcesses()
    {
        return $this->hasMany(ConversionProcess::class);
    }
}
