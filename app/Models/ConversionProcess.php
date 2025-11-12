<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConversionProcess extends Model
{
    use HasFactory;

    protected $table = 'conversion_processes';

    protected $fillable = [
        'conversion_id',
        'quantity_made',
        'used_attributes',
        'processed_at',
    ];

    protected $casts = [
        'used_attributes' => 'array',
        'processed_at' => 'datetime',
    ];

    public function conversion()
    {
        return $this->belongsTo(Conversion::class, 'conversion_id');
    }

    public function product()
    {
        return $this->conversion ? $this->conversion->product() : null;
    }
}
