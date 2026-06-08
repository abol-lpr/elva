<?php

namespace Modules\Product\app\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $table = 'product_variants';
    protected $fillable = [
        'product_id',
        'color_name',
        'color_code',
        'stock',
    ];


    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
