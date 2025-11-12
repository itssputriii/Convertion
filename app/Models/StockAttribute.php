<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockAttribute extends Model
{
    protected $table = 'stock_attributes';
    protected $fillable = [
        'name',
        'description',
        'stock'
    ];

    public function conversions()
    {
        return $this->hasMany(Conversion::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_stock_attribute', 'stock_attribute_id', 'product_id');
    }
}
