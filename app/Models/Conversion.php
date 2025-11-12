<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversion extends Model
{
    protected $table = 'conversions';
    protected $fillable = [
        'product_id',
        'attribute_id',
        'quantity_needed'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function stockAttribute()
    {
        return $this->belongsTo(StockAttribute::class, 'attribute_id');
    }

        public function attribute()
    {
        return $this->belongsTo(StockAttribute::class, 'attribute_id');
    }

    public function process() 
    {
        return $this->hasOne(ConversionProcess::class);
    }
}
